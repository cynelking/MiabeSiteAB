<?php

namespace App\Http\Controllers\API;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->where('is_active', true)
            ->with('vendor.vendorProfile')
            ->orderByDesc('id');

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where('name', 'like', "%{$q}%");
        }

        return response()->json($query->paginate(15));
    }

    public function show(Product $product)
    {
        return response()->json([
            'product' => $product->load('vendor.vendorProfile'),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if ($user->role !== UserRole::Vendor) {
            return response()->json(['message' => 'Only vendors can create products'], 403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'images' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $product = Product::create(array_merge($data, [
            'vendor_id' => $user->id,
            'is_active' => $data['is_active'] ?? true,
        ]));

        return response()->json(['product' => $product], 201);
    }

    public function update(Request $request, Product $product)
    {
        $user = $request->user();
        if ($user->role !== UserRole::Vendor || $product->vendor_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'images' => ['sometimes', 'nullable', 'array'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $product->fill($data)->save();

        return response()->json(['product' => $product]);
    }

    public function destroy(Request $request, Product $product)
    {
        $user = $request->user();
        if ($user->role !== UserRole::Vendor || $product->vendor_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $product->delete();

        return response()->json(['message' => 'Deleted']);
    }
}

