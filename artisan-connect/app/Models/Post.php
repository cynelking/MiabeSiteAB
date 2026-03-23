<?php

namespace App\Models;

use App\Enums\PostMediaType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    protected $appends = [
        'display_media_url',
    ];

    protected $fillable = [
        'user_id',
        'caption',
        'media_url',
        'media_type',
        'media_disk',
        'media_path',
        'shared_post_id',
    ];

    protected function casts(): array
    {
        return [
            'media_type' => PostMediaType::class,
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getDisplayMediaUrlAttribute(): ?string
    {
        if ($this->media_disk === 'public' && $this->media_path) {
            return '/storage/' . ltrim(str_replace('\\', '/', $this->media_path), '/');
        }

        if (!$this->media_url) {
            return null;
        }

        $parts = parse_url($this->media_url);

        if (!empty($parts['path'])) {
            $url = $parts['path'];

            if (!empty($parts['query'])) {
                $url .= '?' . $parts['query'];
            }

            return $url;
        }

        return $this->media_url;
    }

    protected static function booted(): void
    {
        static::deleting(function (self $post) {
            if ($post->media_disk && $post->media_path) {
                Storage::disk($post->media_disk)->delete($post->media_path);
            }
        });
    }

    public function originalPost()
    {
        return $this->belongsTo(Post::class, 'shared_post_id');
    }

    public function likes()
    {
        return $this->hasMany(PostLike::class);
    }

    public function comments()
    {
        return $this->hasMany(PostComment::class);
    }

    public function favorites()
    {
        return $this->hasMany(PostFavorite::class);
    }
}
