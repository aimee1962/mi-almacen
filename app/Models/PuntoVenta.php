<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PuntoVenta extends Model
{
    use HasFactory;

    // Si la tabla se llama "puntos_venta" (con S)
    protected $table = 'puntos_venta';  // ← Agrega esto si es necesario

    protected $fillable = [
        'nombre',
        'ubicacion',
    ];
}