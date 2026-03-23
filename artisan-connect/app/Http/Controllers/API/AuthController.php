<?php

namespace App\Http\Controllers\API;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ArtisanProfile;
use App\Models\ClientProfile;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::defaults()],
            'role' => ['required', 'string', 'in:client,artisan,vendor,admin'],
            'phone' => ['nullable', 'string', 'max:50'],
            'avatar_url' => ['nullable', 'string', 'max:2048'],

            'artisan_profile.category' => ['nullable', 'string', 'max:255'],
            'artisan_profile.bio' => ['nullable', 'string'],
            'artisan_profile.skills' => ['nullable', 'array'],
            'artisan_profile.address' => ['nullable', 'string', 'max:255'],
            'artisan_profile.lat' => ['nullable', 'numeric', 'between:-90,90'],
            'artisan_profile.lng' => ['nullable', 'numeric', 'between:-180,180'],

            'vendor_profile.shop_name' => ['nullable', 'string', 'max:255'],
            'vendor_profile.description' => ['nullable', 'string'],
            'vendor_profile.address' => ['nullable', 'string', 'max:255'],
            'vendor_profile.lat' => ['nullable', 'numeric', 'between:-90,90'],
            'vendor_profile.lng' => ['nullable', 'numeric', 'between:-180,180'],

            'client_profile.address' => ['nullable', 'string', 'max:255'],
            'client_profile.lat' => ['nullable', 'numeric', 'between:-90,90'],
            'client_profile.lng' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $role = UserRole::from($data['role']);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $role,
            'phone' => $data['phone'] ?? null,
            'avatar_url' => $data['avatar_url'] ?? null,
        ]);

        if ($role === UserRole::Client) {
            $clientProfile = $data['client_profile'] ?? [];
            ClientProfile::create(array_merge($clientProfile, ['user_id' => $user->id]));
        }

        if ($role === UserRole::Artisan) {
            $artisanProfile = $data['artisan_profile'] ?? [];
            ArtisanProfile::create(array_merge($artisanProfile, ['user_id' => $user->id]));
        }

        if ($role === UserRole::Vendor) {
            $vendorProfile = $data['vendor_profile'] ?? [];
            if (!isset($vendorProfile['shop_name'])) {
                return response()->json(['message' => 'vendor_profile.shop_name is required for vendor role'], 422);
            }

            VendorProfile::create(array_merge($vendorProfile, ['user_id' => $user->id]));
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user->load(['clientProfile', 'artisanProfile', 'vendorProfile']),
            'token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 422);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user->load(['clientProfile', 'artisanProfile', 'vendorProfile']),
            'token' => $token,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'user' => $request->user()->load(['clientProfile', 'artisanProfile', 'vendorProfile']),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logged out']);
    }
}
