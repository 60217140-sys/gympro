<?php

namespace App\Services;

use App\Models\Socio;
use App\Models\Plan;
use App\Models\Pago;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MembresiaService
{
    public function renovar(Socio $socio, Plan $plan, Carbon $inicio, string $medio, User $usuario): Pago
    {
        return DB::transaction(function () use ($socio, $plan, $inicio, $medio, $usuario) {
            // Validar solape de membresías (RN-05)
            $solape = $socio->membresias()
                ->where('estado', 'vigente')
                ->where('fecha_fin', '>=', $inicio)
                ->exists();

            if ($solape) {
                throw ValidationException::withMessages([
                    'fecha_inicio' => 'El socio ya tiene una membresía vigente.',
                ]);
            }

            // Crear membresía (RN-02)
            $membresia = $socio->membresias()->create([
                'plan_id' => $plan->id,
                'fecha_inicio' => $inicio,
                'fecha_fin' => $inicio->copy()->addDays($plan->duracion_dias),
                'estado' => 'vigente',
            ]);

            // Registrar pago (RN-07)
            return $membresia->pagos()->create([
                'user_id' => $usuario->id,
                'monto' => $plan->precio,
                'medio_pago' => $medio,
                'fecha_pago' => now(),
                'estado' => 'registrado',
            ]);
        });
    }
}