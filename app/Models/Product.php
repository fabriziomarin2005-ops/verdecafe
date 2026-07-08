<?php

namespace App\Models;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'price',
        'stock', 'sku', 'sunlight_requirement', 'watering_frequency',
        'difficulty_level', 'image_path', 'is_active'
    ];

    // Un producto pertenece a una categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Un producto puede estar en muchos detalles de órdenes
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
