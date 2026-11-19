<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'clase_id',
        'socio_id',
        'fecha',
        'estado',
    ];

    public function clase()
    {
        return $this->belongsTo(Clase::class);
    }

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }
}