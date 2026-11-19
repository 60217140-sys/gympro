<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class InformeController extends Controller
{
    public function index(Request $request)
    {
        $fechaDia = $request->input('fecha', Carbon::today()->toDateString());
        $mesSeleccionado = $request->input('mes', Carbon::now()->format('Y-m'));

        $datosDia = $this->obtenerMetricasPeriodo('dia', $fechaDia);
        $datosMes = $this->obtenerMetricasPeriodo('mes', $mesSeleccionado);

        return view('informes.index', compact('fechaDia', 'mesSeleccionado', 'datosDia', 'datosMes'));
    }

    public function exportarPdf(Request $request)
    {
        $tipo = $request->input('tipo', 'dia');
        $valor = $tipo === 'mes'
            ? $request->input('mes', Carbon::now()->format('Y-m'))
            : $request->input('fecha', Carbon::today()->toDateString());

        $datos = $this->obtenerMetricasPeriodo($tipo, $valor);

        return view('informes.pdf', compact('tipo', 'valor', 'datos'));
    }

    private function obtenerMetricasPeriodo(string $tipo, string $valor): array
    {
        if ($tipo === 'mes') {
            $inicio = Carbon::parse($valor . '-01')->startOfMonth();
            $fin = $inicio->copy()->endOfMonth();
            $tituloPeriodo = 'INFORME MENSUAL — ' . mb_strtoupper($inicio->translatedFormat('F Y'));
        } else {
            $inicio = Carbon::parse($valor)->startOfDay();
            $fin = $inicio->copy()->endOfDay();
            $tituloPeriodo = 'INFORME DIARIO — ' . $inicio->format('d/m/Y');
        }

        $ventas = DB::table('ventas')
            ->whereBetween('created_at', [$inicio, $fin])
            ->orderBy('id', 'desc')
            ->get();

        $totalIngresos = 0;
        $totalEfectivo = 0;
        $totalTarjeta = 0;
        $totalYape = 0;

        $ingresosMembresias = 0;
        $ingresosPases = 0;
        $ingresosPos = 0;

        $cantMembresias = 0;
        $cantPases = 0;
        $cantVentasPos = 0;

        foreach ($ventas as $v) {
            $monto = (float) $v->total;
            $totalIngresos += $monto;

            $m = strtolower($v->medio_pago ?? '');
            if (str_contains($m, 'mixto')) {
                preg_match('/efectivo:\s*s\/\s*([0-9.]+)/i', $m, $matchEf);
                preg_match('/tarjeta:\s*s\/\s*([0-9.]+)/i', $m, $matchTarj);
                preg_match('/yape\/plin:\s*s\/\s*([0-9.]+)/i', $m, $matchYape);

                $totalEfectivo += isset($matchEf[1]) ? (float) $matchEf[1] : 0;
                $totalTarjeta += isset($matchTarj[1]) ? (float) $matchTarj[1] : 0;
                $totalYape += isset($matchYape[1]) ? (float) $matchYape[1] : 0;
            } elseif (str_contains($m, 'efec')) {
                $totalEfectivo += $monto;
            } elseif (str_contains($m, 'tarj') || str_contains($m, 'cred') || str_contains($m, 'deb')) {
                $totalTarjeta += $monto;
            } else {
                $totalYape += $monto;
            }

            $clienteInfo = strtolower(($v->cliente_nombre ?? '') . ' ' . ($v->observacion ?? ''));
            if (str_contains($clienteInfo, 'plan:') || str_contains($clienteInfo, 'membres')) {
                $ingresosMembresias += $monto;
                $cantMembresias++;
            } elseif (str_contains($clienteInfo, 'pase diario')) {
                $ingresosPases += $monto;
                $cantPases++;
            } else {
                $ingresosPos += $monto;
                $cantVentasPos++;
            }
        }

        $totalAsistencias = Schema::hasTable('asistencias')
            ? DB::table('asistencias')->whereBetween('created_at', [$inicio, $fin])->count()
            : 0;

        $nuevosSocios = Schema::hasTable('socios')
            ? DB::table('socios')->whereBetween('created_at', [$inicio, $fin])->count()
            : 0;

        $topProductos = collect();
        foreach (['detalle_ventas', 'venta_detalles'] as $tablaDet) {
            if (Schema::hasTable($tablaDet)) {
                $cols = Schema::getColumnListing($tablaDet);
                $colNombre = in_array('descripcion', $cols) ? 'descripcion' : (in_array('concepto', $cols) ? 'concepto' : null);
                if ($colNombre) {
                    $topProductos = DB::table($tablaDet)
                        ->join('ventas', "$tablaDet.venta_id", '=', 'ventas.id')
                        ->whereBetween('ventas.created_at', [$inicio, $fin])
                        ->whereNotNull("$tablaDet.producto_id")
                        ->select(
                            "$tablaDet.$colNombre as nombre",
                            DB::raw("SUM($tablaDet.cantidad) as unidades"),
                            DB::raw("SUM($tablaDet.subtotal) as recaudado")
                        )
                        ->groupBy("$tablaDet.$colNombre")
                        ->orderByDesc('unidades')
                        ->limit(5)
                        ->get();
                }
                break;
            }
        }

        return [
            'titulo_periodo' => $tituloPeriodo,
            'inicio' => $inicio->format('d/m/Y'),
            'fin' => $fin->format('d/m/Y'),
            'total_ingresos' => $totalIngresos,
            'total_efectivo' => $totalEfectivo,
            'total_tarjeta' => $totalTarjeta,
            'total_yape' => $totalYape,
            'ingresos_membresias' => $ingresosMembresias,
            'ingresos_pases' => $ingresosPases,
            'ingresos_pos' => $ingresosPos,
            'cant_membresias' => $cantMembresias,
            'cant_pases' => $cantPases,
            'cant_ventas_pos' => $cantVentasPos,
            'total_operaciones' => $ventas->count(),
            'total_asistencias' => $totalAsistencias,
            'nuevos_socios' => $nuevosSocios,
            'top_productos' => $topProductos,
            'ventas' => $ventas,
        ];
    }
}
