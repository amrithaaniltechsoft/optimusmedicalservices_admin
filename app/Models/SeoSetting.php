<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SeoSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'page_key',
        'page_name',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'canonical_url',
        'robots',
    ];

    public function getOgImageUrlAttribute(): ?string
    {
        return $this->og_image
            ? Storage::disk('public')->url($this->og_image)
            : null;
    }
}
