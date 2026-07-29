<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id',
        'quantity',
        'type',
        'origin_type',
        'origin_id',
        'destination_type',
        'destination_id',
        'user_id',
        'notes',
    ];

    // Relación con Producto
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relación con Usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔥 Relación polimórfica para el origen (Proveedor)
    public function origin()
    {
        return $this->morphTo();
    }

    // 🔥 Relación polimórfica para el destino (PuntoVenta)
    public function destination()
    {
        return $this->morphTo();
    }
    public function puntoVenta()
    {
        return $this->belongsTo(PuntoVenta::class);
    }
}