<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageWidget extends Model
{
    protected $fillable = [
        'locale',
        'component_key',
        'title_override',
        'is_enabled',
        'sort_order',
    ];

    protected $casts = [
        'is_enabled' => 'bool',
        'sort_order' => 'int',
    ];
}
