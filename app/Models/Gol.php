<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gol extends Model
{
    protected $table = 'goles';

    protected $fillable = [
        'partido_id',
        'jugador_id',
        'equipo',
        'minuto',
        'occurred_at'
    ];
}
