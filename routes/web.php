<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Caja;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocioController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\MembresiaController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\AccesoController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\ClaseController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\InformeController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // Panel Principal sincronizado exactamente con Caja
    Route::get('/dashboard', function () {
        $caja = Caja::where('estado', 'abierta')->latest()->first();

        $diasSemana = [
            1 => ['label' => 'Lun', 'count' => 0],
            2 => ['label' => 'Mar', 'count' => 0],
            3 => ['label' => 'Mie', 'count' => 0],
            4 => ['label' => 'Jue', 'count' => 0],
            5 => ['label' => 'Vie', 'count' => 0],
            6 => ['label' => 'Sab', 'count' => 0],
            7 => ['label' => 'Dom', 'count' => 0],
        ];

        if (!$caja) {
            return view('dashboard', [
                'cajaAbierta' => false,
                'sociosActivosTurno' => 0,
                'ingresosHoy' => 0,
                'asistenciasHoy' => 0,
                'ultimosAccesos' => collect(),
                'diasSemana' => $diasSemana,
                'maxDia' => 1,
                'diaActual' => (int) now()->dayOfWeekIso,
            ]);
        }

        $hoy = Carbon::today()->toDateString();

        // Misma consulta exacta que CajaController para que los montos sean idénticos
        $ventasTurno = DB::table('ventas')
            ->where(function ($query) use ($caja, $hoy) {
                $query->whereDate('created_at', $hoy)
                      ->orWhere('created_at', '>=', $caja->created_at);
            })
            ->orderBy('id', 'desc')
            ->get();

        $ingresosHoy = (float) $ventasTurno->sum('total');
        $asistenciasHoy = $ventasTurno->count();
        $sociosActivosTurno = 0;

        foreach ($ventasTurno as $v) {
            $texto = strtolower(($v->observacion ?? '') . ' ' . ($v->cliente_nombre ?? ''));
            if (!str_contains($texto, 'pase diario') && !str_contains($texto, 'pase día')) {
                $sociosActivosTurno++;
            }
        }

        // Estadística semanal
        $inicioSemana = now()->startOfWeek();
        $ventasSemana = DB::table('ventas')
            ->where('created_at', '>=', $inicioSemana)
            ->get();

        foreach ($ventasSemana as $vs) {
            $diaNum = (int) Carbon::parse($vs->created_at)->dayOfWeekIso;
            if (isset($diasSemana[$diaNum])) {
                $diasSemana[$diaNum]['count']++;
            }
        }

        $maxDia = max(1, collect($diasSemana)->max('count'));

        $ultimosAccesos = $ventasTurno->take(4)->map(function ($v) {
            $nombreLimpio = trim(preg_replace('/\(.*?\)/', '', $v->cliente_nombre ?? 'Cliente'));
            $partes = explode(' ', $nombreLimpio);
            $iniciales = strtoupper(substr($partes[0] ?? 'U', 0, 1) . substr($partes[1] ?? '', 0, 1));
            $esPase = str_contains(strtolower(($v->observacion ?? '') . ' ' . ($v->cliente_nombre ?? '')), 'pase');

            return (object) [
                'nombre' => $nombreLimpio ?: ($v->cliente_nombre ?? 'Cliente'),
                'iniciales' => $iniciales ?: 'US',
                'plan' => $esPase ? 'Pase Diario' : ($v->observacion ?? 'Membresía Activa'),
                'hora' => Carbon::parse($v->created_at)->format('h:i A'),
            ];
        });

        return view('dashboard', [
            'cajaAbierta' => true,
            'sociosActivosTurno' => $sociosActivosTurno,
            'ingresosHoy' => $ingresosHoy,
            'asistenciasHoy' => $asistenciasHoy,
            'ultimosAccesos' => $ultimosAccesos,
            'diasSemana' => $diasSemana,
            'maxDia' => $maxDia,
            'diaActual' => (int) now()->dayOfWeekIso,
        ]);
    })->name('dashboard');

    // Perfil de Usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Módulos compartidos: Recepción y Administrador
    Route::middleware(['role:recepcion,admin'])->group(function () {
        Route::resource('socios', SocioController::class);

        // Registro rápido desde Renovación de Membresía
        Route::post('/socios/registro-rapido', [MembresiaController::class, 'registrarSocioRapido'])->name('socios.rapido');
        Route::post('/clientes/registro-rapido', [MembresiaController::class, 'registrarClienteRapido'])->name('clientes.rapido');

        // Rutas de Renovación de Membresía
        Route::get('/membresias/renovar', [MembresiaController::class, 'renovarForm'])->name('membresias.renovar');
        Route::get('/membresias/create', [MembresiaController::class, 'renovarForm'])->name('membresias.create');
        Route::post('/membresias/renovar', [MembresiaController::class, 'renovar'])->name('membresias.renovar.store');
        Route::get('/pagos/{pago}/comprobante', [PagoController::class, 'comprobante'])->name('membresias.comprobante');

        // Informes y Estadísticas (Diario, Mensual y PDF)
        Route::get('/informes', [InformeController::class, 'index'])->name('informes.index');
        Route::get('/informes/pdf', [InformeController::class, 'exportarPdf'])->name('informes.pdf');

        // Mantenemos /acceso redirigiendo o apuntando a acceso.index por compatibilidad
        Route::get('/acceso', [AccesoController::class, 'index'])->name('acceso.index');

        // Reservas de Clases
        Route::post('/clases/{clase}/reservas', [ReservaController::class, 'store'])->name('reservas.store');

        // Control de Caja
        Route::get('/caja/data', [CajaController::class, 'data'])->name('caja.data');
        Route::get('/caja', [CajaController::class, 'index'])->name('caja.index');
        Route::post('/caja/abrir', [CajaController::class, 'abrir'])->name('caja.abrir');
        Route::post('/caja/cerrar', [CajaController::class, 'cerrar'])->name('caja.cerrar');

        // Almacén / Productos / POS
        Route::get('/productos/boleta/{venta}', [ProductoController::class, 'boleta'])->name('productos.boleta');
        Route::post('/productos/vender', [ProductoController::class, 'vender'])->name('productos.vender');
        Route::post('/productos/{producto}/agregar-stock', [ProductoController::class, 'agregarStock'])->name('productos.agregarStock');
        Route::resource('productos', ProductoController::class);
    });

    // Módulos exclusivos del Administrador
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('planes', PlanController::class);
        Route::post('/pagos/{pago}/anular', [PagoController::class, 'anular'])->name('pagos.anular');
        Route::get('/reportes/ingresos', [ReporteController::class, 'ingresos'])->name('reportes.ingresos');
    });

    // Módulos del Entrenador
    Route::middleware(['role:entrenador,admin'])->group(function () {
        Route::resource('clases', ClaseController::class);
    });
});

require __DIR__.'/auth.php';