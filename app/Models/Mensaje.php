<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mensaje extends Model
{
    protected $table = 'mensajes';

    protected $fillable = [
        'texto',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'user_id'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'estado' => 'boolean'
    ];

    public function scopeVigentes($query)
    {
        $now = now();
        return $query->where('estado', true)
            ->where('fecha_inicio', '<=', $now)
            ->where('fecha_fin', '>=', $now);
    }
}
