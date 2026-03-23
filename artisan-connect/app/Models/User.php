<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    protected $appends = [
        'display_avatar_url',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar_url',
        'preferences',
        'is_suspended',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'preferences' => 'array',
            'is_suspended' => 'boolean',
        ];
    }

    public function artisanProfile()
    {
        return $this->hasOne(ArtisanProfile::class);
    }

    public function vendorProfile()
    {
        return $this->hasOne(VendorProfile::class);
    }

    public function clientProfile()
    {
        return $this->hasOne(ClientProfile::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function postFavorites()
    {
        return $this->hasMany(PostFavorite::class);
    }

    public function getDisplayAvatarUrlAttribute(): string
    {
        if ($this->avatar_url) {
            if (str_starts_with($this->avatar_url, 'http://') || str_starts_with($this->avatar_url, 'https://') || str_starts_with($this->avatar_url, '/')) {
                return $this->avatar_url;
            }

            return '/storage/' . ltrim(str_replace('\\', '/', $this->avatar_url), '/');
        }

        return asset('images/default-avatar.svg');
    }

    public function bookingsAsClient()
    {
        return $this->hasMany(Booking::class, 'client_id');
    }

    public function bookingsAsArtisan()
    {
        return $this->hasMany(Booking::class, 'artisan_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'vendor_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'artisan_id');
    }

    public function productFavorites()
    {
        return $this->hasMany(ProductFavorite::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'client_id');
    }

    public function orderItemsAsVendor()
    {
        return $this->hasMany(OrderItem::class, 'vendor_id');
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function notifications()
    {
        return $this->morphMany(DatabaseNotification::class, 'notifiable')->latest();
    }

    public function promotionRequests()
    {
        return $this->hasMany(PromotionRequest::class);
    }

    public function allowsNotificationType(string $kind): bool
    {
        $preferences = $this->preferences ?? [];

        $map = [
            'like' => 'notify_likes',
            'comment' => 'notify_comments',
            'message' => 'notify_messages',
            'booking' => 'notify_bookings',
            'order' => 'notify_orders',
        ];

        $key = $map[$kind] ?? null;

        if (! $key) {
            return true;
        }

        return array_key_exists($key, $preferences) ? (bool) $preferences[$key] : true;
    }
}
