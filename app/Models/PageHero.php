<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PageHero extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'page_key',
        'page_name',
        'eyebrow',
        'title',
        'description',
        'image',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }
}
