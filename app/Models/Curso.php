<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'creditos',
        'cupo_maximo',
        'modalidad',
        'estado',
        'catedratico_id',
    ];

    // Un curso pertenece a un catedrático
    public function catedratico()
    {
        return $this->belongsTo(Catedratico::class);
    }
}