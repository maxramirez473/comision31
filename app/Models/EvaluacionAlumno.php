<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluacionAlumno extends Model
{
    protected $table = 'evaluacion__alumnos';
    protected $fillable = [
        'evaluacion_id',
        'alumno_id',
        'nota',
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'evaluacion_id');
    }

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }
}
