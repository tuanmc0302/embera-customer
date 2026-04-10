<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPageSetting extends Model
{
    protected $fillable = [
        'locale',
        'hero_title',
        'hero_excerpt',
        'sections_json',
    ];

    protected $casts = [
        'sections_json' => 'array',
    ];
}
