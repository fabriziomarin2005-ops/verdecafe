<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'customer_name', 'customer_phone',
        'delivery_address', 'total_amount', 'status'
    ];

    // Una orden tiene muchos items/productos dentro
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Una orden pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
