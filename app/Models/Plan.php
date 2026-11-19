<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $table = 'planes';

    protected $fillable = [
        'nombre',
        'duracion_dias',
        'precio',
        'activo',
    ];

    public function membresias()
    {
        return $this->hasMany(Membresia::class);
    }
}