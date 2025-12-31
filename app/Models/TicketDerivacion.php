<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketDerivacion extends Model
{
    protected $table = 'ticket_derivaciones';

    protected $fillable = [
        'ticket_id',
        'area_origen_id',
        'area_destino_id',
        'user_id',
        'observacion'
    ];
}
