<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPillar extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'section_title',
        'pillars',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pillars' => 'array',
        ];
    }
}
