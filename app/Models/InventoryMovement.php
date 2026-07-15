<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    use HasFactory;

    protected $fillable = ['restock_id', 'product_id', 'quantity', 'unit_cost', 'total_cost', 'type'];

    public function restock()
    {
        return $this->belongsTo(Restock::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
