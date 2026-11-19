<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clase extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'entrenador_id',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'cupo',
    ];

    public function entrenador()
    {
        return $this->belongsTo(User::class, 'entrenador_id');
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}