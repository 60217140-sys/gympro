<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    use HasFactory;

    protected $table = 'cajas';

    protected $fillable = [
        'fecha',
        'user_id',
        'monto_apertura',
        'monto_inicial',
        'total_sistema',
        'monto_real',
        'monto_contado',
        'diferencia',
        'estado',
    ];

    protected $casts = [
        'fecha'          => 'date',
        'monto_apertura' => 'decimal:2',
        'monto_inicial'  => 'decimal:2',
        'total_sistema'  => 'decimal:2',
        'monto_real'     => 'decimal:2',
        'monto_contado'  => 'decimal:2',
        'diferencia'     => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}