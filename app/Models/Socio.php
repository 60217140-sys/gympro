<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Socio extends Model
{
    use HasFactory;

    protected $fillable = [
        'dni',
        'nombres',
        'apellidos',
        'telefono',
        'email',
        'fecha_nacimiento',
        'estado',
    ];

    public function membresias()
    {
        return $this->hasMany(Membresia::class);
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}