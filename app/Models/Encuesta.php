<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Encuesta extends Model
{
    use HasFactory;

    protected $fillable = [
        'empresa_id',
        'titulo',
        'descripcion',
        'fecha_inicio',
        'fecha_fin'
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function preguntas()
    {
        return $this->hasMany(Pregunta::class);
    }
}
