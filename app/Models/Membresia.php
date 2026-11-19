<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membresia extends Model
{
    use HasFactory;

    protected $fillable = [
        'socio_id',
        'plan_id',
        'fecha_inicio',
        'fecha_fin',
        'estado',
    ];

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }
}