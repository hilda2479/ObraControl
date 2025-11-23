<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use HasFactory;

    protected $fillable = [
        'obra_id',
        'nombre',
        'ruta_archivo',
        'tipo_archivo',
        'fase_id',
    ];

    public function obra()
    {
        return $this->belongsTo(Obra::class);
    }

    public function fase()
    {
        return $this->belongsTo(Fase::class);
    }
}