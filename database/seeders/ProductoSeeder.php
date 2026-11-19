<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        Producto::create([
            'codigo' => 'PROD-001',
            'nombre' => 'Agua Mineral 500ml',
            'precio' => 2.50,
            'stock' => 50,
            'stock_minimo' => 10,
        ]);

        Producto::create([
            'codigo' => 'PROD-002',
            'nombre' => 'Bebida Rehidratante 600ml',
            'precio' => 5.00,
            'stock' => 30,
            'stock_minimo' => 8,
        ]);

        Producto::create([
            'codigo' => 'PROD-003',
            'nombre' => 'Proteína Whey 1kg',
            'precio' => 120.00,
            'stock' => 10,
            'stock_minimo' => 3,
        ]);

        Producto::create([
            'codigo' => 'PROD-004',
            'nombre' => 'Barra de Proteína',
            'precio' => 7.50,
            'stock' => 4,
            'stock_minimo' => 5,
        ]);
    }
}