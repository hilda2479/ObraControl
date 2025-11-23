<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colaborador extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'colaboradores';

    protected $fillable = [
        'user_id',
        'nombre_completo',
        'puesto',
        'email',
        'telefono',
    ];

    /**
     * Un Colaborador pertenece al Usuario que lo registró.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function obras()
{
    // 'colaborador_obra'
    return $this->belongsToMany(Obra::class, 'colaborador_obra');
}
}