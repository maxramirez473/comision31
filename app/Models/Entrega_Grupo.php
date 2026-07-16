<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrega_Grupo extends Model
{
    protected $table = 'entrega__grupos';
    protected $fillable = [
        'entrega_id',
        'grupo_id',
        'comentario',
        'archivo',
    ];

    public function entrega()
    {
        return $this->belongsTo(Entrega::class, 'entrega_id');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }
}
