<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable = [
        'name',
        'slug',
        'description',
        'images',
        'tags',
        'price',
        'discount',
        'dokan_id',
    ];

    protected $casts = [
        'images' => 'array',
        'tags' => 'array',
    ];

    public function dokan()
    {
        return $this->belongsTo(Dokan::class);

    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function order_item()
    {
        return $this->hasMany(Orderitem::class);
    }
}
