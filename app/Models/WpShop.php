<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WpShop extends Model
{
    protected $table = 'wp_shops';

    protected $fillable = [
        'shop_id',
        'shop_name',
        'image_l',
        'image_s',
        'address',
        'business_hours',
        'lat',
        'lng',
        'currency',
        'deposit',
        'shop_tel',
        'country_code',
        'available',
        'open_all_day',
        'close_all_day',
        'distance',
        'slots_on',
        'slots_off',
        'pricing_json',
        'pricing_str',
        'city',
        'district',
        'province',
        'last_updated',
    ];

    protected $casts = [
        'available' => 'boolean',
        'open_all_day' => 'boolean',
        'close_all_day' => 'boolean',
        'deposit' => 'decimal:2',
        'distance' => 'decimal:2',
        'lat' => 'decimal:8',
        'lng' => 'decimal:8',
        'last_updated' => 'datetime',
    ];
}
