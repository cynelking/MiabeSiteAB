<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArtisanProfile extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
        'category',
        'skills',
        'address',
        'lat',
        'lng',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'lat' => 'float',
            'lng' => 'float',
            'is_verified' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'artisan_id', 'user_id');
    }
}
