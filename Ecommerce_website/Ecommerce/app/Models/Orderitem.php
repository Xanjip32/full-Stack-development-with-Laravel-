<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orderitem extends Model
{
    //
      protected $fillable = [
        'order_id',
        'product_id',
        'qty',
        
        
    ];

     public function product()
    {
        return $this->belongsTo(Product::class);
    }

     public function order()
    {
        return $this->belongsTo(Order::class);
    }





}
