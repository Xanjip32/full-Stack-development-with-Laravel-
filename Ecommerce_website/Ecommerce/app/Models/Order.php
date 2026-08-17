<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable = [
        'user_id',
        'dokan_id',
        'total_amount',
        'status',
        'payment_status',
        'payment_method',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dokan()
    {
        return $this->belongsTo(Dokan::class);
    }

    public function order_item()
    {
        return $this->belongsTo(Orderitem::class);
    }
}
