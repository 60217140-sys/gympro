<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Socio;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AccesoController extends Controller
{
    public function index()
    {
        $caja = Caja::where('estado', 'abierta')->latest()->first();

        // Estructura inicial en CERO (estado al abrir caja o si está cerrada)
        $rangosHoras = [
            '06:00' => ['label' => '06:00 AM', 'count' => 0],
            '09:00' => ['label' => '09:00 AM', 'count' => 0],
            '12:00' => ['label' => '12:00 PM', 'count' => 0],
            '15:00' => ['label' => '03:00 PM', 'count' => 0],
            '18:00' => ['label' => '06:00 PM', 'count' => 0],
            '21:00' => ['label' => '09:00 PM', 'count' => 0],
        ];

        if (!$caja) {
            return view('acceso.index', [
                'cajaAbierta' => false,
                'totalAccesosHoy' => 0,
                'sociosHoyCount' => 0,
                'clientesHoyCount' => 0,
                'pctSocios' => 0,
                'pctClientes' => 0,
                'horaPico' => '--:--',
                'personasHoraPico' => 0,
                'rangosHoras' => $rangosHoras,
                'maxBar' => 1,
                'pctAnual' => 0,
                'pctMensual' => 0,
                'pctEventual' => 0,
                'registros' => collect(),
            ]);
        }

        // Consultar movimientos reales generados DESDE que se abrió esta caja
      $hoy = Carbon::today()->toDateString();

        $ventasTurno = DB::table('ventas')
            ->where(function ($query) use ($caja, $hoy) {
                $query->whereDate('created_at', $hoy)
                      ->orWhere('created_at', '>=', $caja->created_at);
            })
            ->orderBy('id', 'desc')
            ->get();

        $sociosHoyCount = 0;
        $clientesHoyCount = 0;
        $anualCount = 0;
        $mensualCount = 0;
        $registros = collect();

        foreach ($ventasTurno as $venta) {
            $nombreRaw = $venta->cliente_nombre ?? 'Cliente General';
            $conceptoRaw = strtolower(($venta->observacion ?? '') . ' ' . $nombreRaw);
            $horaRegistro = Carbon::parse($venta->created_at);

            // Clasificar entre Socio (Membresía) y Cliente (Pase Diario)
            $esPaseDiario = str_contains($conceptoRaw, 'pase diario') || str_contains($conceptoRaw, 'pase día');

            if ($esPaseDiario) {
                $clientesHoyCount++;
                $tipo = 'Cliente';
                $planLabel = 'Pase Diario';
            } else {
                $sociosHoyCount++;
                $tipo = 'Socio';
                if (str_contains($conceptoRaw, 'anual') || str_contains($conceptoRaw, 'trimestral')) {
                    $anualCount++;
                } else {
                    $mensualCount++;
                }
                $planLabel = $venta->observacion ?? 'Membresía Activa';
            }

            // Agrupar en el bloque horario correspondiente para el gráfico de barras
            $hora = (int)$horaRegistro->format('H');
            if ($hora < 9) {
                $rangosHoras['06:00']['count']++;
            } elseif ($hora < 12) {
                $rangosHoras['09:00']['count']++;
            } elseif ($hora < 15) {
                $rangosHoras['12:00']['count']++;
            } elseif ($hora < 18) {
                $rangosHoras['15:00']['count']++;
            } elseif ($hora < 21) {
                $rangosHoras['18:00']['count']++;
            } else {
                $rangosHoras['21:00']['count']++;
            }

            $nombreLimpio = trim(preg_replace('/\(.*?\)/', '', $nombreRaw));
            $partes = explode(' ', $nombreLimpio);
            $iniciales = strtoupper(substr($partes[0] ?? 'U', 0, 1) . substr($partes[1] ?? '', 0, 1));

            $registros->push((object)[
                'nombre' => $nombreLimpio ?: $nombreRaw,
                'iniciales' => $iniciales ?: 'US',
                'tipo' => $tipo,
                'dni' => $venta->cliente_dni ?? 'S/N',
                'hora' => $horaRegistro->format('h:i A'),
                'plan' => $planLabel,
                'permitido' => true,
            ]);
        }

        $totalAccesosHoy = $sociosHoyCount + $clientesHoyCount;

        // Porcentajes KPI
        $pctSocios = $totalAccesosHoy > 0 ? round(($sociosHoyCount / $totalAccesosHoy) * 100) : 0;
        $pctClientes = $totalAccesosHoy > 0 ? round(($clientesHoyCount / $totalAccesosHoy) * 100) : 0;

        // Porcentajes Gráfico Circular (Tipo de Usuarios)
        $pctAnual = $totalAccesosHoy > 0 ? round(($anualCount / $totalAccesosHoy) * 100) : 0;
        $pctMensual = $totalAccesosHoy > 0 ? round(($mensualCount / $totalAccesosHoy) * 100) : 0;
        $pctEventual = $totalAccesosHoy > 0 ? max(0, 100 - $pctAnual - $pctMensual) : 0;

        // Calcular Hora Pico real
        $horaPico = '--:--';
        $personasHoraPico = 0;
        $maxBar = 1;

        foreach ($rangosHoras as $rango => $info) {
            if ($info['count'] > $personasHoraPico) {
                $personasHoraPico = $info['count'];
                $maxBar = $info['count'];
                $horaFin = str_pad((int)substr($rango, 0, 2) + 3, 2, '0', STR_PAD_LEFT) . ':00';
                $horaPico = "{$rango} - {$horaFin}";
            }
        }

        return view('acceso.index', compact(
            'caja',
            'totalAccesosHoy',
            'sociosHoyCount',
            'clientesHoyCount',
            'pctSocios',
            'pctClientes',
            'horaPico',
            'personasHoraPico',
            'rangosHoras',
            'maxBar',
            'pctAnual',
            'pctMensual',
            'pctEventual',
            'registros'
        ) + ['cajaAbierta' => true]);
    }
}