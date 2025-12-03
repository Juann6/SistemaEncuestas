<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Empresa;
use App\Models\Encuesta;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear un usuario por defecto
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Crear empresas por defecto
        $empresa1 = Empresa::create([
            'nombre' => 'Empresa Alpha',
            'nit' => '900111222',
            'direccion' => 'Calle 123 #45-67',
            'telefono' => '3214567890',
        ]);

        $empresa2 = Empresa::create([
            'nombre' => 'Empresa Beta',
            'nit' => '900333444',
            'direccion' => 'Carrera 10 #20-30',
            'telefono' => '3109876543',
        ]);

        // Crear encuestas por defecto asociadas a cada empresa
        Encuesta::create([
            'empresa_id' => $empresa1->id,
            'titulo' => 'Encuesta de Satisfacción del Cliente',
            'descripcion' => 'Evalúa la experiencia del cliente con nuestros servicios.',
            'fecha_inicio' => now(),
            'fecha_fin' => now()->addDays(30),
        ]);

        Encuesta::create([
            'empresa_id' => $empresa1->id,
            'titulo' => 'Encuesta de Calidad del Producto',
            'descripcion' => 'Analiza la percepción del cliente sobre los productos.',
            'fecha_inicio' => now(),
            'fecha_fin' => now()->addDays(15),
        ]);

        Encuesta::create([
            'empresa_id' => $empresa2->id,
            'titulo' => 'Encuesta Interna de Clima Laboral',
            'descripcion' => 'Evalúa el ambiente de trabajo dentro de la empresa.',
            'fecha_inicio' => now(),
            'fecha_fin' => now()->addDays(45),
        ]);
    }
}
