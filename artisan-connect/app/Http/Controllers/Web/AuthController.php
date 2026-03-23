<?php

namespace App\Http\Controllers\Web;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ArtisanProfile;
use App\Models\ClientProfile;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            'role' => ['required', 'string', 'in:client,artisan,vendor'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'category' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'skills' => ['nullable', 'string', 'max:2000'],
            'shop_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $role = UserRole::from($data['role']);

        if ($role === UserRole::Vendor && empty($data['shop_name'])) {
            return back()
                ->withErrors(['shop_name' => 'Le nom de la boutique est obligatoire pour un vendeur.'])
                ->withInput();
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $role,
            'phone' => $data['phone'] ?? null,
        ]);

        if ($role === UserRole::Client) {
            ClientProfile::create([
                'user_id' => $user->id,
                'address' => $data['address'] ?? null,
                'lat' => $data['lat'] ?? null,
                'lng' => $data['lng'] ?? null,
            ]);
        }

        if ($role === UserRole::Artisan) {
            ArtisanProfile::create([
                'user_id' => $user->id,
                'category' => $data['category'] ?? null,
                'bio' => $data['bio'] ?? null,
                'skills' => isset($data['skills']) ? array_values(array_filter(array_map('trim', preg_split('/[,;]+/', $data['skills'])))) : null,
                'address' => $data['address'] ?? null,
                'lat' => $data['lat'] ?? null,
                'lng' => $data['lng'] ?? null,
            ]);
        }

        if ($role === UserRole::Vendor) {
            VendorProfile::create([
                'user_id' => $user->id,
                'shop_name' => $data['shop_name'],
                'description' => $data['description'] ?? null,
                'address' => $data['address'] ?? null,
                'lat' => $data['lat'] ?? null,
                'lng' => $data['lng'] ?? null,
            ]);
        }

        Auth::login($user);

        return redirect()->route('account')->with('status', 'Compte cree avec succes.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, true)) {
            return back()
                ->withErrors(['email' => 'Identifiants invalides.'])
                ->withInput();
        }

        if ($request->user()?->is_suspended) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'Ce compte a ete suspendu par l administration.'])
                ->withInput();
        }

        $request->session()->regenerate();

        return redirect()->route('account')->with('status', 'Connecte.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Deconnecte.');
    }
}
