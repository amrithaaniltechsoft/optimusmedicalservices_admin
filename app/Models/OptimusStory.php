<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class OptimusStory extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'eyebrow',
        'title',
        'description',
        'image_1',
        'image_2',
        'image_3',
        'foundation_year',
        'foundation_title',
        'foundation_subtitle',
        'values',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'values' => 'array',
        ];
    }

    public function getImage1UrlAttribute(): ?string
    {
        return $this->image_1 ? Storage::disk('public')->url($this->image_1) : null;
    }

    public function getImage2UrlAttribute(): ?string
    {
        return $this->image_2 ? Storage::disk('public')->url($this->image_2) : null;
    }

    public function getImage3UrlAttribute(): ?string
    {
        return $this->image_3 ? Storage::disk('public')->url($this->image_3) : null;
    }
}
