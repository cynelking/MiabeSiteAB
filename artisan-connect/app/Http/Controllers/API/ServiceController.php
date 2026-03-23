<?php

namespace App\Http\Controllers\API;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(User $artisan)
    {
        if ($artisan->role !== UserRole::Artisan) {
            return response()->json(['message' => 'Not an artisan'], 404);
        }

        return response()->json([
            'services' => Service::where('artisan_id', $artisan->id)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if ($user->role !== UserRole::Artisan) {
            return response()->json(['message' => 'Only artisans can create services'], 403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $service = Service::create(array_merge($data, [
            'artisan_id' => $user->id,
            'is_active' => $data['is_active'] ?? true,
        ]));

        return response()->json(['service' => $service], 201);
    }

    public function update(Request $request, Service $service)
    {
        $user = $request->user();
        if ($user->role !== UserRole::Artisan || $service->artisan_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'duration_minutes' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $service->fill($data)->save();

        return response()->json(['service' => $service]);
    }

    public function destroy(Request $request, Service $service)
    {
        $user = $request->user();
        if ($user->role !== UserRole::Artisan || $service->artisan_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $service->delete();

        return response()->json(['message' => 'Deleted']);
    }
}

