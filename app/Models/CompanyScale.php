<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyScale extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'eyebrow',
        'title',
        'description',
        'button_label',
        'stats',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stats' => 'array',
        ];
    }
}
