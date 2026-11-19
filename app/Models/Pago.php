<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = [
        'membresia_id',
        'user_id',
        'monto',
        'medio_pago',
        'fecha_pago',
        'estado',
        'motivo_anulacion',
    ];

    public function membresia()
    {
        return $this->belongsTo(Membresia::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}