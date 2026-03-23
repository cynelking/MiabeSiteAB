<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        $user->update($data);

        return back()->with('status', 'Informations du profil mises a jour.');
    }

    public function updateAvatar(Request $request)
    {
        $data = $request->validate([
            'avatar' => ['required', 'image', 'max:4096'],
        ]);

        $path = $data['avatar']->store('avatars/' . date('Y/m'), 'public');

        $request->user()->update([
            'avatar_url' => $path,
        ]);

        return back()->with('status', 'Photo de profil mise a jour.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => $data['password'],
        ]);

        return back()->with('status', 'Mot de passe mis a jour.');
    }

    public function updatePreferences(Request $request)
    {
        $data = $request->validate([
            'notify_likes' => ['nullable', 'boolean'],
            'notify_comments' => ['nullable', 'boolean'],
            'notify_messages' => ['nullable', 'boolean'],
            'notify_bookings' => ['nullable', 'boolean'],
            'notify_orders' => ['nullable', 'boolean'],
            'newsletter' => ['nullable', 'boolean'],
            'profile_visibility' => ['required', Rule::in(['public', 'private'])],
        ]);

        $request->user()->update([
            'preferences' => [
                'notify_likes' => $request->boolean('notify_likes'),
                'notify_comments' => $request->boolean('notify_comments'),
                'notify_messages' => $request->boolean('notify_messages'),
                'notify_bookings' => $request->boolean('notify_bookings'),
                'notify_orders' => $request->boolean('notify_orders'),
                'newsletter' => $request->boolean('newsletter'),
                'profile_visibility' => $data['profile_visibility'],
            ],
        ]);

        return back()->with('status', 'Parametres enregistres.');
    }
}
