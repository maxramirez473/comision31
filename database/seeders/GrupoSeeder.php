<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Grupo;

class GrupoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $grupos = [
            [
                'nombre' => 'Eflet',
                'trabajo_practico' => 'Logística de Distribución Farmacéutica.',
                'descripcion_trabajo' => 'Descripción',
            ],
            [
                'nombre' => 'Gestión de Canchas',
                'trabajo_practico' => 'Gestión Deportiva.',
                'descripcion_trabajo' => 'Descripción del Trabajo Práctico 2',
            ],
            [
                'nombre' => 'StateFlow',
                'trabajo_practico' => 'Sistema de Trazabilidad Industrial y Control de Calidad.',
                'descripcion_trabajo' => 'Descripción del Trabajo Práctico 2',
            ],
            [
                'nombre' => 'Monu Burguer',
                'trabajo_practico' => 'Gestión de Pedidos y Ventas para Restaurantes.',
                'descripcion_trabajo' => 'Descripción del Trabajo Práctico 2',
            ],
            [
                'nombre' => 'AdoptMascota',
                'trabajo_practico' => 'Gestión de refugio de animales',
                'descripcion_trabajo' => 'Descripción del Trabajo Práctico 2',
            ],
            [
                'nombre' => 'MiTecnico',
                'trabajo_practico' => 'Sistema de Intermediación de Servicios Técnicos Verificados.',
                'descripcion_trabajo' => 'Descripción del Trabajo Práctico 2',
            ],
            [
                'nombre' => 'RentFlow',
                'trabajo_practico' => 'Gestión Administrativa y Financiera Inmobiliaria.',
                'descripcion_trabajo' => 'Descripción del Trabajo Práctico 2',
            ],
            [
                'nombre' => 'Salux',
                'trabajo_practico' => 'Gestión de Turnos Medios Accesibles.',
                'descripcion_trabajo' => 'Descripción del Trabajo Práctico 2',
            ],
            [
                'nombre' => 'Scaps',
                'trabajo_practico' => 'E-comerce de nicho.',
                'descripcion_trabajo' => 'Descripción del Trabajo Práctico 2',
            ],
            [
                'nombre' => 'Veo Tu Micro',
                'trabajo_practico' => 'Gestión de abordaje de autobús público para personas con discapacidad visual.',
                'descripcion_trabajo' => 'Descripción del Trabajo Práctico 2',
            ],
            // Agrega más grupos según sea necesario
        ];

        foreach ($grupos as $grupo) {
            Grupo::create($grupo);
        }
    }
}
