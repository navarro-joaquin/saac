<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{
    protected $table = 'videos';

    protected $fillable = [
        'titulo',
        'ruta_archivo',
        'orden',
        'estado'
    ];

    protected $appends = ['url'];

    public function getUrlAttribute()
    {
        return Storage::url($this->ruta_archivo);
    }
}
