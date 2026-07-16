<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrega extends Model
{
    protected $table = 'entregas';
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function grupos()
    {
        return $this->belongsToMany(Grupo::class, 'entrega__grupos', 'entrega_id', 'grupo_id')
                    ->withPivot('comentario', 'archivo')
                    ->withTimestamps();
    }
}
