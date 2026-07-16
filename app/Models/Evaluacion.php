<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{
    protected $table = 'evaluaciones';
    protected $fillable = [
        'nombre',
        'descripcion',
        'nota_aprobacion',
        'nota_promocion',
    ];

    public function alumnos()
    {
        return $this->belongsToMany(Alumno::class, 'evaluacion__alumnos', 'evaluacion_id', 'alumno_id')
                    ->withPivot('nota')
                    ->withTimestamps();
    }
}
