<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'client')
            ->whereNull('email_verified_at')
            ->where('created_at', '<', '2026-03-23 22:10:00')
            ->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        //
    }
};
