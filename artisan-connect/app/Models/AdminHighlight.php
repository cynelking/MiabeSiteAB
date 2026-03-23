<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminHighlight extends Model
{
    protected $fillable = [
        'highlightable_type',
        'highlightable_id',
        'title',
        'subtitle',
        'media_url',
        'cta_label',
        'priority',
        'is_active',
    ];

    protected $appends = [
        'display_title',
        'display_subtitle',
        'display_media_url',
        'display_url',
        'display_cta_label',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'priority' => 'integer',
        ];
    }

    public function highlightable()
    {
        return $this->morphTo();
    }

    public function getDisplayTitleAttribute(): string
    {
        if ($this->title) {
            return $this->title;
        }

        $item = $this->highlightable;

        return match (true) {
            $item instanceof Product => $item->name,
            $item instanceof Post => $item->author?->name ? 'Publication de ' . $item->author->name : 'Publication',
            $item instanceof User && ($item->role?->value ?? $item->role) === 'vendor' => $item->vendorProfile?->shop_name ?? $item->name,
            $item instanceof User => $item->name,
            default => 'Mise en avant',
        };
    }

    public function getDisplaySubtitleAttribute(): string
    {
        if ($this->subtitle) {
            return $this->subtitle;
        }

        $item = $this->highlightable;

        return match (true) {
            $item instanceof Product => $item->description ?? 'Produit recommande par l administration.',
            $item instanceof Post => $item->caption ?? 'Publication mise en avant.',
            $item instanceof User && ($item->role?->value ?? $item->role) === 'vendor' => $item->vendorProfile?->description ?? 'Boutique mise en avant.',
            $item instanceof User => $item->artisanProfile?->bio ?? 'Profil mis en avant.',
            default => 'Contenu mis en avant sur la plateforme.',
        };
    }

    public function getDisplayMediaUrlAttribute(): string
    {
        if ($this->media_url) {
            if (str_starts_with($this->media_url, 'http://') || str_starts_with($this->media_url, 'https://') || str_starts_with($this->media_url, '/')) {
                return $this->media_url;
            }

            return '/storage/' . ltrim(str_replace('\\', '/', $this->media_url), '/');
        }

        $item = $this->highlightable;

        return match (true) {
            $item instanceof Product => $this->resolveProductMedia($item),
            $item instanceof Post => $item->display_media_url ?? ($item->author?->display_avatar_url ?? asset('images/default-avatar.svg')),
            $item instanceof User => $item->display_avatar_url,
            default => asset('images/default-avatar.svg'),
        };
    }

    public function getDisplayUrlAttribute(): string
    {
        $item = $this->highlightable;

        return match (true) {
            $item instanceof Product => route('products.show', $item),
            $item instanceof Post => route('posts.index'),
            $item instanceof User && ($item->role?->value ?? $item->role) === 'vendor' => route('vendors.show', $item),
            $item instanceof User && ($item->role?->value ?? $item->role) === 'artisan' => route('artisans.show', $item),
            default => '/',
        };
    }

    public function getDisplayCtaLabelAttribute(): string
    {
        if ($this->cta_label) {
            return $this->cta_label;
        }

        $item = $this->highlightable;

        return match (true) {
            $item instanceof Product => 'Voir le produit',
            $item instanceof Post => 'Ouvrir la publication',
            $item instanceof User && ($item->role?->value ?? $item->role) === 'vendor' => 'Voir la boutique',
            $item instanceof User && ($item->role?->value ?? $item->role) === 'artisan' => 'Voir le profil',
            default => 'Decouvrir',
        };
    }

    protected function resolveProductMedia(Product $product): string
    {
        $firstImage = collect($product->images ?? [])->first();

        if ($firstImage) {
            if (str_starts_with($firstImage, 'http://') || str_starts_with($firstImage, 'https://') || str_starts_with($firstImage, '/')) {
                return $firstImage;
            }

            return '/storage/' . ltrim(str_replace('\\', '/', $firstImage), '/');
        }

        return $product->vendor?->display_avatar_url ?? asset('images/default-avatar.svg');
    }
}
