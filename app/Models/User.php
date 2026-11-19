<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // admin, recepcion, entrenador
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    public function clases()
    {
        return $this->hasMany(Clase::class, 'entrenador_id');
    }
}