<?php

namespace App\Enums;

enum UserRole: string
{
    case Client = 'client';
    case Artisan = 'artisan';
    case Vendor = 'vendor';
    case Admin = 'admin';
}

