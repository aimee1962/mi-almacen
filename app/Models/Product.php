<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'stock',
        'min_stock',
        'max_stock',
        'description',
        'category_id',
        'image',
        'unit_id',
    ];

    // Relación con Categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relación con Unidad de medida (NUEVA)
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }


}