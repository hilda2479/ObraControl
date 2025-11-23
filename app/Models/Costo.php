<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Costo extends Model
{
    use HasFactory;

    protected $fillable = [
        'obra_id',
        'descripcion',
        'categoria',
        'cantidad',
        'unidad',
        'precio_unitario',
        'monto_total',
        'fecha_gasto',
    ];

    // relacion de ahora costo a obra => muchos a uno
    public function obra()
    {
        return $this->belongsTo(Obra::class);
    }
}