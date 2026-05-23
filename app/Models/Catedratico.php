<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catedratico extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'nombres',
        'apellidos',
        'email',
        'telefono',
        'especialidad',
        'titulo',
        'estado',
    ];

    // Un catedrático puede impartir muchos cursos
    public function cursos()
    {
        return $this->hasMany(Curso::class);
    }
}