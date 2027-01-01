<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ContactDetail extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'eyebrow',
        'heading',
        'description',
        'address',
        'phone',
        'phone_href',
        'phone_2',
        'phone_2_href',
        'email',
        'office_image',
        'office_image_alt',
    ];

    public function getOfficeImageUrlAttribute(): ?string
    {
        return $this->office_image
            ? Storage::disk('public')->url($this->office_image)
            : null;
    }
}
