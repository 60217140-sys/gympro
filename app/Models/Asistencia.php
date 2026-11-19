<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'socio_id',
        'fecha_hora',
        'resultado',
    ];

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }
}