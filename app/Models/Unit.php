<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = ['name', 'abbreviation'];

    // Relación: una unidad puede estar en muchos productos
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}