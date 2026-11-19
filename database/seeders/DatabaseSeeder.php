<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Plan;
use App\Models\Socio;
use App\Models\Membresia;
use App\Models\Producto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuarios iniciales
        User::create([
            'name' => 'Administrador Gym',
            'email' => 'admin@gympro.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Recepcionista',
            'email' => 'recepcion@gympro.com',
            'password' => Hash::make('password'),
            'role' => 'recepcion',
        ]);

        User::create([
            'name' => 'Entrenador Principal',
            'email' => 'entrenador@gympro.com',
            'password' => Hash::make('password'),
            'role' => 'entrenador',
        ]);

        // Planes base
        $planMensual = Plan::create(['nombre' => 'Plan Mensual', 'duracion_dias' => 30, 'precio' => 100.00]);
        $planTrimestral = Plan::create(['nombre' => 'Plan Trimestral', 'duracion_dias' => 90, 'precio' => 270.00]);
        Plan::create(['nombre' => 'Plan Anual', 'duracion_dias' => 365, 'precio' => 950.00]);

        // Socio 1: Con Membresía VIGENTE (DNI: 12345678)
        $socioActivo = Socio::create([
            'dni' => '12345678',
            'nombres' => 'Juan',
            'apellidos' => 'Pérez',
            'telefono' => '987654321',
            'email' => 'juan.perez@email.com',
            'fecha_nacimiento' => '1995-05-15',
            'estado' => 'activo',
        ]);

        Membresia::create([
            'socio_id' => $socioActivo->id,
            'plan_id' => $planMensual->id,
            'fecha_inicio' => Carbon::now()->subDays(5),
            'fecha_fin' => Carbon::now()->addDays(25),
            'estado' => 'vigente',
        ]);

        // Socio 2: Con Membresía VENCIDA (DNI: 87654321)
        $socioVencido = Socio::create([
            'dni' => '87654321',
            'nombres' => 'Maria',
            'apellidos' => 'Gómez',
            'telefono' => '912345678',
            'email' => 'maria.gomez@email.com',
            'fecha_nacimiento' => '1998-10-20',
            'estado' => 'activo',
        ]);

        Membresia::create([
            'socio_id' => $socioVencido->id,
            'plan_id' => $planTrimestral->id,
            'fecha_inicio' => Carbon::now()->subDays(100),
            'fecha_fin' => Carbon::now()->subDays(10),
            'estado' => 'vencida',
        ]);

        // Productos de Almacén de prueba (POS)
        Producto::create([
            'codigo' => 'PROD-001',
            'nombre' => 'Agua Mineral 500ml',
            'precio' => 2.50,
            'stock' => 50,
            'stock_minimo' => 10,
            'categoria' => 'Bebidas',
            'imagen' => 'https://images.unsplash.com/photo-1548839140-29a749e1bc4e?w=300&auto=format&fit=crop&q=80',
        ]);

        Producto::create([
            'codigo' => 'PROD-002',
            'nombre' => 'Gatorade 600ml',
            'precio' => 5.00,
            'stock' => 30,
            'stock_minimo' => 8,
            'categoria' => 'Bebidas',
            'imagen' => 'https://images.unsplash.com/photo-1622543925917-763c34d1a86e?w=300&auto=format&fit=crop&q=80',
        ]);

        Producto::create([
            'codigo' => 'PROD-003',
            'nombre' => 'Proteína Whey 1kg',
            'precio' => 120.00,
            'stock' => 10,
            'stock_minimo' => 3,
            'categoria' => 'Suplementos',
            'imagen' => 'https://images.unsplash.com/photo-1579722821273-0f6c7d44362f?w=300&auto=format&fit=crop&q=80',
        ]);

        Producto::create([
            'codigo' => 'PROD-004',
            'nombre' => 'Barra de Proteína',
            'precio' => 7.50,
            'stock' => 4,
            'stock_minimo' => 5,
            'categoria' => 'Snacks',
            'imagen' => 'https://images.unsplash.com/photo-1622484210800-885108e122b5?w=300&auto=format&fit=crop&q=80',
        ]);
    }
}