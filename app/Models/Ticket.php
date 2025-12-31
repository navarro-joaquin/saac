<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $table = 'tickets';

    protected $fillable = [
        'numero',
        'tipo_id',
        'area_id',
        'user_id',
        'ubicacion_id',
        'estado',
        'solicitado_en',
        'atendido_en',
        'finalizado_en',
    ];

    protected $casts = [
        'solicitado_en' => 'datetime',
        'atendido_en' => 'datetime',
        'finalizado_en' => 'datetime',
        'estado' => 'integer'
    ];

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoTicket::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function operador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ubicacion(): BelongsTo
    {
        return $this->belongsTo(Ubicacion::class);
    }
}
