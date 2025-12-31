<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ubicacion extends Model
{
    protected $table = 'ubicaciones';

    protected $fillable = [
        'area_id',
        'nombre',
        'codigo',
        'estado'
    ];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }
}
