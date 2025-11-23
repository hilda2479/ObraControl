<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obra extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nombre',
        'ubicacion',
        'cliente',
        'fecha_inicio',
        'fecha_estimada_termino',
        'coste_estimado',
        'coste_actual',
        'avance',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_estimada_termino' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function colaboradores()
    {
        // colaborador_obra'
        return $this->belongsToMany(Colaborador::class, 'colaborador_obra');
    }

    // relacion de obra a costo => uno a muchos
    public function costos()
    {
        return $this->hasMany(Costo::class);
    }

    public function fases()
    {
        return $this->hasMany(Fase::class);
    }

    // relación de obra a documento
    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }
}
