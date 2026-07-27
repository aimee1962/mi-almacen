<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores'; // <-- ESPECIFICA EL NOMBRE DE LA TABLA

    protected $fillable = ['nombre', 'email', 'telefono', 'direccion'];
}