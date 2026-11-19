<?php

namespace App\Http\Controllers;

use App\Models\Socio;
use App\Models\Plan;
use App\Models\Caja;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MembresiaController extends Controller
{
    public function renovarForm()
    {
        $socios = Socio::orderBy('nombres')->get();
        $planes = Plan::all();

        return view('membresias.renovar', compact('socios', 'planes'));
    }

    public function create()
    {
        return $this->renovarForm();
    }

    public function renovar(Request $request)
    {
        $request->validate([
            'socio_id' => 'required|exists:socios,id',
            'plan_id' => 'required|exists:planes,id',
            'fecha_inicio' => 'required|date',
            'medio_pago' => 'required|string',
            'monto_efectivo' => 'nullable|numeric|min:0',
            'monto_segundo' => 'nullable|numeric|min:0',
            'segundo_medio' => 'nullable|string',
        ]);

        $caja = Caja::where('estado', 'abierta')->latest()->first();

        if (!$caja) {
            return redirect()->back()->with('error', 'La caja debe estar ABIERTA para procesar el pago de renovación.');
        }

        $socio = Socio::findOrFail($request->socio_id);
        $plan = Plan::findOrFail($request->plan_id);

        // Validar cuadre si eligió Pago Mixto
        $medioPagoParaVenta = $request->medio_pago;
        if ($request->medio_pago === 'mixto') {
            $ef = (float) $request->input('monto_efectivo', 0);
            $seg = (float) $request->input('monto_segundo', 0);
            if (abs(($ef + $seg) - (float)$plan->precio) > 0.05 || $ef <= 0 || $seg <= 0) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "En Pago Mixto, la suma de ambos montos debe ser igual a S/ " . number_format($plan->precio, 2) . ".");
            }
            $tipoSeg = $request->input('segundo_medio') === 'tarjeta' ? 'TARJETA' : 'YAPE/PLIN';
            $medioPagoParaVenta = sprintf("MIXTO (EFECTIVO: S/ %.2f | %s: S/ %.2f)", $ef, $tipoSeg, $seg);
        }

        $fechaInicio = Carbon::parse($request->fecha_inicio);
        $fechaFin = $fechaInicio->copy()->addDays($plan->duracion_dias ?? 30);

        // 1. Actualizar socio
        $socio->update([
            'plan_id' => $plan->id,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'estado' => 'activo'
        ]);

        // 2. Obtener o crear membresía en SQLite
        $membresiaId = DB::table('membresias')->where('socio_id', $socio->id)->value('id');
        
        if (!$membresiaId) {
            $estadosCandidatos = ['activa', 'ACTIVA', 'Activa', 'activo', 'ACTIVO', 'Activo', 'vigente', 'VIGENTE', '1'];
            $tablaMembresiasSql = DB::selectOne("SELECT sql FROM sqlite_master WHERE type='table' AND name='membresias'");
            if ($tablaMembresiasSql && preg_match('/estado.*?CHECK\s*\((.*?)\)/is', $tablaMembresiasSql->sql, $matchesEstado)) {
                preg_match_all("/'([^']+)'/", $matchesEstado[1], $estadosPermitidos);
                if (!empty($estadosPermitidos[1])) {
                    $estadosCandidatos = array_merge($estadosPermitidos[1], $estadosCandidatos);
                }
            }

            foreach (array_unique($estadosCandidatos) as $est) {
                try {
                    $membresiaId = DB::table('membresias')->insertGetId([
                        'socio_id' => $socio->id,
                        'plan_id' => $plan->id,
                        'fecha_inicio' => $fechaInicio->toDateString(),
                        'fecha_fin' => $fechaFin->toDateString(),
                        'estado' => $est,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    break;
                } catch (\Exception $e) {
                    continue;
                }
            }
        } else {
            DB::table('membresias')->where('id', $membresiaId)->update([
                'plan_id' => $plan->id,
                'fecha_inicio' => $fechaInicio->toDateString(),
                'fecha_fin' => $fechaFin->toDateString(),
                'updated_at' => now()
            ]);
        }

        // 3. Guardar también en tabla pagos (respetando CHECK de SQLite)
        $medioNormalizado = $this->resolverMedioPago($request->medio_pago, 'pagos');
        if ($membresiaId) {
            try {
                DB::table('pagos')->insert([
                    'membresia_id' => $membresiaId,
                    'monto' => $plan->precio,
                    'medio_pago' => $medioNormalizado,
                    'user_id' => auth()->id(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $e) {
                // Continuar para asegurar el registro en ventas/boleta
            }
        }

        // 4. Registrar en la tabla VENTAS para actualizar Caja, POS y generar BOLETA
        $ventaId = $this->registrarEnVentasYBoleta(
            $socio->dni,
            "{$socio->nombres} {$socio->apellidos} (Plan: {$plan->nombre})",
            $plan->precio,
            $medioPagoParaVenta,
            "Membresía {$plan->nombre} ({$fechaInicio->format('d/m/Y')} al {$fechaFin->format('d/m/Y')})"
        );

        // 5. Incrementar total_sistema en Caja
        $caja->increment('total_sistema', $plan->precio);

        // 6. Redirigir directamente a la Boleta
        if ($ventaId && \Route::has('productos.boleta')) {
            return redirect()->route('productos.boleta', $ventaId)
                ->with('success', "Membresía renovada para {$socio->nombres} {$socio->apellidos} (+ S/ " . number_format($plan->precio, 2) . ").");
        }

        return redirect()->route('caja.index')
            ->with('success', "Membresía renovada para {$socio->nombres} {$socio->apellidos} (+ S/ " . number_format($plan->precio, 2) . ").");
    }

    public function registrarSocioRapido(Request $request)
    {
        $request->validate([
            'dni' => 'required|string|max:8|unique:socios,dni',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
        ]);

        $socio = null;
        foreach (['inactivo', 'INACTIVO', 'activo', 'ACTIVO'] as $estadoProbar) {
            try {
                $socio = Socio::create([
                    'dni' => trim($request->dni),
                    'nombres' => trim($request->nombres),
                    'apellidos' => trim($request->apellidos),
                    'telefono' => $request->telefono,
                    'estado' => $estadoProbar,
                ]);
                break;
            } catch (\Exception $e) {
                continue;
            }
        }

        return redirect()->back()
            ->with('success', "Socio {$socio->nombres} {$socio->apellidos} registrado. Ahora selecciónalo y elige su plan.")
            ->with('nuevo_socio_id', $socio->id);
    }

    public function registrarClienteRapido(Request $request)
    {
        $request->validate([
            'dni' => 'required|string|max:8',
            'nombre' => 'required|string|max:150',
            'monto' => 'required|numeric|min:1',
            'medio_pago' => 'required|string',
            'monto_efectivo' => 'nullable|numeric|min:0',
            'monto_segundo' => 'nullable|numeric|min:0',
            'segundo_medio' => 'nullable|string',
        ]);

        $caja = Caja::where('estado', 'abierta')->latest()->first();

        if (!$caja) {
            return redirect()->back()->with('error', 'La caja debe estar ABIERTA para cobrar un pase diario de cliente.');
        }

        $medioPagoParaVenta = $request->medio_pago;
        if ($request->medio_pago === 'mixto') {
            $ef = (float) $request->input('monto_efectivo', 0);
            $seg = (float) $request->input('monto_segundo', 0);
            $tipoSeg = $request->input('segundo_medio') === 'tarjeta' ? 'TARJETA' : 'YAPE/PLIN';
            $medioPagoParaVenta = sprintf("MIXTO (EFECTIVO: S/ %.2f | %s: S/ %.2f)", $ef, $tipoSeg, $seg);
        }

        // Registrar en VENTAS para actualizar Caja, POS y generar BOLETA
        $ventaId = $this->registrarEnVentasYBoleta(
            trim($request->dni),
            trim($request->nombre) . " (Pase Diario)",
            $request->monto,
            $medioPagoParaVenta,
            "Pase Diario de Entrenamiento - " . now()->format('d/m/Y')
        );

        $caja->increment('total_sistema', $request->monto);

        // Redirigir directamente a la Boleta del cliente
        if ($ventaId && \Route::has('productos.boleta')) {
            return redirect()->route('productos.boleta', $ventaId)
                ->with('success', "Pase diario registrado para {$request->nombre} (+ S/ " . number_format($request->monto, 2) . ").");
        }

        return redirect()->route('caja.index')
            ->with('success', "Pase diario registrado para {$request->nombre} (+ S/ " . number_format($request->monto, 2) . ").");
    }

    /**
     * Inserta el cobro en la tabla ventas con folio autogenerado para que sume en Caja y genere Boleta
     */
    private function registrarEnVentasYBoleta($dni, $clienteNombre, $monto, $medioPagoInput, $concepto)
    {
        // Si es pago mixto, conservar el desglose completo en ventas si la tabla lo permite
        $medioVenta = str_starts_with(strtoupper($medioPagoInput), 'MIXTO')
            ? $this->resolverMedioPagoMixto($medioPagoInput)
            : $this->resolverMedioPago($medioPagoInput, 'ventas');

        $columnas = Schema::getColumnListing('ventas');

        $ultimoId = (DB::table('ventas')->max('id') ?? 0) + 1;
        $folio = 'B001-' . str_pad($ultimoId, 6, '0', STR_PAD_LEFT);

        $datosVenta = [
            'total' => $monto,
            'medio_pago' => $medioVenta,
            'user_id' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (in_array('cliente_dni', $columnas)) $datosVenta['cliente_dni'] = $dni;
        if (in_array('cliente_nombre', $columnas)) $datosVenta['cliente_nombre'] = $clienteNombre;
        if (in_array('cliente', $columnas)) $datosVenta['cliente'] = $clienteNombre;
        if (in_array('numero_boleta', $columnas)) $datosVenta['numero_boleta'] = $folio;
        if (in_array('folio', $columnas)) $datosVenta['folio'] = $folio;
        if (in_array('serie', $columnas)) $datosVenta['serie'] = 'B001';
        if (in_array('observacion', $columnas)) $datosVenta['observacion'] = $concepto;
        if (in_array('concepto', $columnas)) $datosVenta['concepto'] = $concepto;

        $ventaId = DB::table('ventas')->insertGetId($datosVenta);

        // Insertar línea de detalle para la boleta
        foreach (['detalle_ventas', 'venta_detalles'] as $tablaDetalle) {
            if (Schema::hasTable($tablaDetalle)) {
                $colsDetalle = Schema::getColumnListing($tablaDetalle);
                $detalle = [
                    'venta_id' => $ventaId,
                    'cantidad' => 1,
                    'precio_unitario' => $monto,
                    'subtotal' => $monto,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                if (in_array('descripcion', $colsDetalle)) $detalle['descripcion'] = $concepto;
                if (in_array('concepto', $colsDetalle)) $detalle['concepto'] = $concepto;
                if (in_array('producto_nombre', $colsDetalle)) $detalle['producto_nombre'] = $concepto;
                if (in_array('precio', $colsDetalle)) $detalle['precio'] = $monto;

                try {
                    DB::table($tablaDetalle)->insert($detalle);
                } catch (\Exception $e) {
                    // Continuar si producto_id es obligatorio en detalle_ventas
                }
            }
        }

        return $ventaId;
    }

    /**
     * Verifica si la tabla ventas permite texto libre (como MIXTO) o tiene restricción CHECK
     */
    private function resolverMedioPagoMixto($textoMixto)
    {
        $tablaSql = DB::selectOne("SELECT sql FROM sqlite_master WHERE type='table' AND name='ventas'");
        if ($tablaSql && preg_match('/medio_pago.*?CHECK\s*\((.*?)\)/is', $tablaSql->sql)) {
            return $this->resolverMedioPago('efectivo', 'ventas');
        }
        return $textoMixto;
    }

    /**
     * Resuelve el string exacto permitido por el CHECK de SQLite para medio_pago
     */
    private function resolverMedioPago($inputRaw, $tabla)
    {
        $input = strtolower($inputRaw);
        $tablaSql = DB::selectOne("SELECT sql FROM sqlite_master WHERE type='table' AND name=?", [$tabla]);

        if ($tablaSql && preg_match('/medio_pago.*?CHECK\s*\((.*?)\)/is', $tablaSql->sql, $matches)) {
            preg_match_all("/'([^']+)'/", $matches[1], $valores);
            if (!empty($valores[1])) {
                foreach ($valores[1] as $val) {
                    if (in_array($input, ['yape_plin', 'yape', 'plin']) && preg_match('/yape|plin|transf/i', $val)) {
                        return $val;
                    }
                    if ($input === 'tarjeta' && preg_match('/tarj|cred|deb/i', $val)) {
                        return $val;
                    }
                    if (in_array($input, ['efectivo', 'mixto']) && preg_match('/efec|cash/i', $val)) {
                        return $val;
                    }
                }
            }
        }

        if (in_array($input, ['yape_plin', 'yape', 'plin'])) return 'yape_plin';
        if ($input === 'tarjeta') return 'tarjeta';
        return 'efectivo';
    }
}