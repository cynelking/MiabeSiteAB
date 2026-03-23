<?php

namespace App\Http\Controllers\API;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->where('role', UserRole::Vendor->value)
            ->with('vendorProfile');

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhereHas('vendorProfile', function ($p) use ($q) {
                        $p->where('shop_name', 'like', "%{$q}%");
                    });
            });
        }

        return response()->json($query->paginate(15));
    }

    public function show(User $vendor)
    {
        if ($vendor->role !== UserRole::Vendor) {
            return response()->json(['message' => 'Not a vendor'], 404);
        }

        return response()->json([
            'vendor' => $vendor->load(['vendorProfile', 'products']),
        ]);
    }
}

