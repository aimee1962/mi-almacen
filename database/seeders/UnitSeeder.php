<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['name' => 'Unidad', 'abbreviation' => 'u'],
            ['name' => 'Kilogramo', 'abbreviation' => 'kg'],
            ['name' => 'Gramo', 'abbreviation' => 'g'],
            ['name' => 'Libra', 'abbreviation' => 'lb'],
            ['name' => 'Litro', 'abbreviation' => 'l'],
            ['name' => 'Caja de 12', 'abbreviation' => 'caja 12'],
            ['name' => 'Caja de 24', 'abbreviation' => 'caja 24'],
            ['name' => 'Metro', 'abbreviation' => 'm'],
            ['name' => 'Centímetro', 'abbreviation' => 'cm'],
        ];

        foreach ($units as $unit) {
            Unit::create($unit);
        }
    }
}