<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Evaluacion;

class EvaluacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $evaluaciones = [
            [
                'nombre' => 'Examen Parcial',
                'descripcion' => 'Examen parcial teórico de la materia.',
            ],
            [
                'nombre' => 'Recuperatorio Parcial',
                'descripcion' => 'Recuperatorio parcial de la materia.',
            ],
            [
                'nombre' => 'Segundo Recuperatorio Parcial',
                'descripcion' => 'Examen final de la materia.',
            ],
            [
                'nombre' => 'Trabajo Práctico Integrador',
                'descripcion' => 'Trabajo práctico integrador de la materia.',
            ],
            [
                'nombre' => 'Recuperatorio Trabajo Práctico Integrador',
                'descripcion' => 'Recuperatorio del trabajo práctico integrador de la materia.',
            ],
            [
                'nombre' => 'Examen Flotante',
                'descripcion' => 'Examen flotante de la materia. Solo se puede recuperar el Parcial o el Trabajo Práctico Integrador.',
            ],
        ];

        foreach ($evaluaciones as $evaluacion) {
            Evaluacion::create($evaluacion);
        }
    }
}
