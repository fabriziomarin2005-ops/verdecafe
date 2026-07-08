<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'product_id', 'quantity', 'price'
    ];

    // Este item pertenece a una orden
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Este item representa a un producto
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
