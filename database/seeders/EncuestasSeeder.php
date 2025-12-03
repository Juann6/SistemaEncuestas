<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Empresa;
use App\Models\Encuesta;

class EncuestasSeeder extends Seeder
{
    public function run(): void
    {
        // Crear una empresa por defecto si no existe
        $empresa = Empresa::firstOrCreate(
            ['nit' => '123456789'],
            [
                'nombre' => 'Empresa Demo',
                'direccion' => 'Calle Principal 123',
                'telefono' => '3001234567'
            ]
        );

        // Crear encuestas por defecto
        Encuesta::firstOrCreate(
            ['titulo' => 'Encuesta de Satisfacción General'],
            [
                'empresa_id' => $empresa->id,
                'descripcion' => 'Evalúa el nivel de satisfacción de los usuarios con el servicio.',
                'fecha_inicio' => now()->format('Y-m-d'),
                'fecha_fin' => now()->addDays(30)->format('Y-m-d'),
            ]
        );

        Encuesta::firstOrCreate(
            ['titulo' => 'Encuesta de Calidad del Servicio'],
            [
                'empresa_id' => $empresa->id,
                'descripcion' => 'Mide la percepción de calidad del servicio brindado.',
                'fecha_inicio' => now()->format('Y-m-d'),
                'fecha_fin' => now()->addDays(45)->format('Y-m-d'),
            ]
        );

        Encuesta::firstOrCreate(
            ['titulo' => 'Encuesta de Atención al Cliente'],
            [
                'empresa_id' => $empresa->id,
                'descripcion' => 'Consulta cómo fue la experiencia de atención.',
                'fecha_inicio' => now()->format('Y-m-d'),
                'fecha_fin' => now()->addDays(60)->format('Y-m-d'),
            ]
        );
    }
}
