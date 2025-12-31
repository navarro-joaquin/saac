<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoTicket extends Model
{
    protected $table = 'tipos_ticket';

    protected $fillable = [
        'nombre',
        'letra',
        'prioridad',
    ];
}
