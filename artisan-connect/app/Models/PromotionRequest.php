<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionRequest extends Model
{
    protected $fillable = [
        'user_id',
        'target_type',
        'target_id',
        'title',
        'description',
        'media_url',
        'cta_label',
        'status',
        'admin_note',
        'approved_highlight_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedHighlight()
    {
        return $this->belongsTo(AdminHighlight::class, 'approved_highlight_id');
    }

    public function getDisplayTargetLabelAttribute(): string
    {
        return match ($this->target_type) {
            'profile' => 'Profil',
            'product' => 'Produit #' . $this->target_id,
            'post' => 'Publication #' . $this->target_id,
            default => 'Contenu',
        };
    }
}
