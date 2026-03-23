<?php

namespace App\Http\Controllers\API;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return response()->json([
            'user' => $request->user()->load(['clientProfile', 'artisanProfile', 'vendorProfile']),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $base = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'avatar_url' => ['sometimes', 'nullable', 'string', 'max:2048'],
        ]);

        if ($base) {
            $user->fill($base)->save();
        }

        if ($user->role === UserRole::Client) {
            $data = $request->validate([
                'client_profile.address' => ['sometimes', 'nullable', 'string', 'max:255'],
                'client_profile.lat' => ['sometimes', 'nullable', 'numeric', 'between:-90,90'],
                'client_profile.lng' => ['sometimes', 'nullable', 'numeric', 'between:-180,180'],
            ]);

            $user->clientProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $data['client_profile'] ?? []
            );
        }

        if ($user->role === UserRole::Artisan) {
            $data = $request->validate([
                'artisan_profile.category' => ['sometimes', 'nullable', 'string', 'max:255'],
                'artisan_profile.bio' => ['sometimes', 'nullable', 'string'],
                'artisan_profile.skills' => ['sometimes', 'nullable', 'array'],
                'artisan_profile.address' => ['sometimes', 'nullable', 'string', 'max:255'],
                'artisan_profile.lat' => ['sometimes', 'nullable', 'numeric', 'between:-90,90'],
                'artisan_profile.lng' => ['sometimes', 'nullable', 'numeric', 'between:-180,180'],
            ]);

            $user->artisanProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $data['artisan_profile'] ?? []
            );
        }

        if ($user->role === UserRole::Vendor) {
            $data = $request->validate([
                'vendor_profile.shop_name' => ['sometimes', 'string', 'max:255'],
                'vendor_profile.description' => ['sometimes', 'nullable', 'string'],
                'vendor_profile.address' => ['sometimes', 'nullable', 'string', 'max:255'],
                'vendor_profile.lat' => ['sometimes', 'nullable', 'numeric', 'between:-90,90'],
                'vendor_profile.lng' => ['sometimes', 'nullable', 'numeric', 'between:-180,180'],
            ]);

            $user->vendorProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $data['vendor_profile'] ?? []
            );
        }

        return response()->json([
            'user' => $user->refresh()->load(['clientProfile', 'artisanProfile', 'vendorProfile']),
        ]);
    }
}

