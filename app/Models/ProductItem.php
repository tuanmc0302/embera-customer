<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductItem extends Model
{
    protected $fillable = [
        'locale',
        'title',
        'subtitle',
        'image_path',
        'size_spec',
        'slots_spec',
        'power_spec',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'bool',
    ];
}
