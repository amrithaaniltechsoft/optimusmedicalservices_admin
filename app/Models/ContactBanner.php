<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ContactBanner extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'eyebrow',
        'heading',
        'description',
        'button_label',
        'button_href',
        'image',
        'image_alt',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }
}
