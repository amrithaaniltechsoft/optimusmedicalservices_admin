<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TrustStrip extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'heading',
        'image',
        'image_alt',
        'card_1_title',
        'card_1_description',
        'card_2_title',
        'card_2_description',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }
}
