<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Alumno extends Model
{
    use HasFactory;
    protected $table = 'alumnos';
    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'legajo',
        'grupo_id',
    ];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function evaluaciones()
    {
        return $this->belongsToMany(Evaluacion::class, 'evaluacion__alumnos', 'alumno_id', 'evaluacion_id')
                    ->withPivot('nota')
                    ->withTimestamps();
    }
}
