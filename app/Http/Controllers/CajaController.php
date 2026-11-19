<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CajaController extends Controller
{
    /**
     * Vista principal de Caja
     */
    public function index()
    {
        $caja = $this->obtenerCajaActual();
        return view('caja.index', compact('caja'));
    }

    /**
     * Endpoint JSON para Alpine.js (route('caja.data'))
     */
    public function data()
    {
        $caja = $this->obtenerCajaActual();
        $resumen = $this->calcularResumenDia($caja);

        $horaActual = (int) now()->format('H');
        $enHorario = ($horaActual >= 6 && $horaActual < 22);

        // Ventas POS del día (si existe tabla ventas)
        $ventas = [];
        if (Schema::hasTable('ventas')) {
            $ventas = DB::table('ventas')
                ->whereDate('created_at', now()->toDateString())
                ->orderByDesc('id')
                ->get()
                ->map(function ($v) {
                    return [
                        'id'             => $v->id,
                        'fecha'          => date('d/m/Y H:i', strtotime($v->created_at)),
                        'cliente_nombre' => $v->cliente_nombre ?? 'Cliente Varios',
                        'medio_pago'     => $v->medio_pago ?? 'efectivo',
                        'total'          => (float) ($v->total ?? 0),
                    ];
                });
        }

        return response()->json([
            'estado'         => $caja ? strtolower($caja->estado) : 'cerrada',
            'monto_apertura' => $resumen['monto_apertura'],
            'total_sistema'  => $resumen['total_sistema'],
            'ventas_total'   => $resumen['ventas_total'],
            'total_efectivo' => $resumen['total_efectivo'],
            'total_tarjeta'  => $resumen['total_tarjeta'],
            'total_yape'     => $resumen['total_yape'],
            'en_horario'     => $enHorario,
            'ventas'         => $ventas,
            'pagos'          => [],
        ]);
    }

    /**
     * Abrir Caja del Día (recibe name="monto_apertura")
     */
    public function abrir(Request $request)
    {
        $request->validate([
            'monto_apertura' => 'required|numeric|min:0',
        ]);

        // Verificar si ya hay una caja abierta
        $abierta = Caja::whereRaw("LOWER(estado) = 'abierta'")->first();
        if ($abierta) {
            return redirect()->route('caja.index')
                ->with('error', 'Ya existe una caja abierta actualmente.');
        }

        $monto = (float) $request->monto_apertura;

        $caja = new Caja();
        $caja->fecha          = now()->toDateString();
        $caja->user_id        = Auth::id();
        $caja->monto_apertura = $monto;
        $caja->total_sistema  = $monto;
        if (Schema::hasColumn('cajas', 'monto_real')) {
            $caja->monto_real = 0;
        }
        if (Schema::hasColumn('cajas', 'monto_contado')) {
            $caja->monto_contado = 0;
        }
        $caja->diferencia     = 0;
        $caja->estado         = 'abierta';
        $caja->save();

        return redirect()->route('caja.index')
            ->with('success', 'Caja abierta correctamente.');
    }

    /**
     * Realizar Arqueo y Cierre de Caja (recibe name="monto_real")
     */
    public function cerrar(Request $request)
    {
        $request->validate([
            'monto_real' => 'required|numeric|min:0',
        ]);

        // Buscar TODAS las cajas abiertas (por si quedaron duplicadas) y cerrarlas
        $cajasAbiertas = Caja::whereRaw("LOWER(estado) = 'abierta'")->orderByDesc('id')->get();

        if ($cajasAbiertas->isEmpty()) {
            return redirect()->route('caja.index')
                ->with('error', 'No hay ninguna caja abierta para cerrar.');
        }

        $cajaPrincipal = $cajasAbiertas->first();
        $resumen = $this->calcularResumenDia($cajaPrincipal);
        $montoReal = (float) $request->monto_real;
        $diferencia = $montoReal - $resumen['total_sistema'];

        foreach ($cajasAbiertas as $caja) {
            $caja->total_sistema = $resumen['total_sistema'];
            if (Schema::hasColumn('cajas', 'monto_real')) {
                $caja->monto_real = $montoReal;
            }
            if (Schema::hasColumn('cajas', 'monto_contado')) {
                $caja->monto_contado = $montoReal;
            }
            $caja->diferencia = $diferencia;
            $caja->estado     = 'cerrada';
            $caja->save();
        }

        return redirect()->route('caja.index')
            ->with('success', 'Arqueo realizado y caja cerrada.');
    }

    /**
     * Obtiene la caja abierta actual o la última cerrada del día
     */
    private function obtenerCajaActual()
    {
        return Caja::whereRaw("LOWER(estado) = 'abierta'")->orderByDesc('id')->first()
            ?? Caja::whereDate('fecha', now()->toDateString())->orderByDesc('id')->first()
            ?? Caja::orderByDesc('id')->first();
    }

    /**
     * Calcula los totales del día incluyendo Pago Mixto
     */
    private function calcularResumenDia($caja)
    {
        $fecha = $caja && $caja->fecha ? date('Y-m-d', strtotime($caja->fecha)) : now()->toDateString();

        $pagos = Pago::where('estado', 'registrado')
            ->whereDate('fecha_pago', $fecha)
            ->get();

        $efectivo = 0;
        $tarjeta  = 0;
        $yape     = 0;

        foreach ($pagos as $p) {
            $medio = strtoupper((string) $p->medio_pago);
            $monto = (float) $p->monto;

            if (str_contains($medio, 'MIXTO')) {
                if (preg_match('/EFECTIVO:\s*S\/?\s*([0-9]+(?:\.[0-9]+)?)/i', $medio, $mEf)) {
                    $efectivo += (float) $mEf[1];
                }
                if (preg_match('/TARJETA:\s*S\/?\s*([0-9]+(?:\.[0-9]+)?)/i', $medio, $mTar)) {
                    $tarjeta += (float) $mTar[1];
                }
                if (preg_match('/YAPE(?:\s*\/\s*PLIN)?:\s*S\/?\s*([0-9]+(?:\.[0-9]+)?)/i', $medio, $mYape)) {
                    $yape += (float) $mYape[1];
                }
            } elseif (str_contains($medio, 'TARJETA')) {
                $tarjeta += $monto;
            } elseif (str_contains($medio, 'YAPE') || str_contains($medio, 'PLIN')) {
                $yape += $monto;
            } else {
                $efectivo += $monto;
            }
        }

        $ventasTotal   = $efectivo + $tarjeta + $yape;
        $montoApertura = ($caja && strtolower($caja->estado) === 'abierta')
            ? (float) ($caja->monto_apertura ?? $caja->monto_inicial ?? 0)
            : (float) ($caja->monto_apertura ?? $caja->monto_inicial ?? 0);

        return [
            'monto_apertura' => $montoApertura,
            'total_efectivo' => $efectivo,
            'total_tarjeta'  => $tarjeta,
            'total_yape'     => $yape,
            'ventas_total'   => $ventasTotal,
            'total_sistema'  => $montoApertura + $ventasTotal,
        ];
    }
}