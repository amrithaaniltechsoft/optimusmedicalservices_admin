<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    use HasUniqueSlug;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'number',
        'title',
        'slug',
        'short_description',
        'overview_heading',
        'overview',
        'image',
        'highlights_heading',
        'highlights',
        'process_heading',
        'process',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'process' => 'array',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image
            ? Storage::disk('public')->url($this->image)
            : null;
    }
}
