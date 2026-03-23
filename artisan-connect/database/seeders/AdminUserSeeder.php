<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\ClientProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@artisanconnect.test'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('Admin@12345'),
                'role' => UserRole::Admin,
                'phone' => '+212600000000',
                'preferences' => [
                    'notify_likes' => true,
                    'notify_comments' => true,
                    'notify_messages' => true,
                    'notify_bookings' => true,
                    'notify_orders' => true,
                    'newsletter' => false,
                    'profile_visibility' => 'public',
                ],
            ]
        );

        ClientProfile::firstOrCreate(
            ['user_id' => $admin->id],
            [
                'address' => 'Administration Artisan Connect',
            ]
        );
    }
}
