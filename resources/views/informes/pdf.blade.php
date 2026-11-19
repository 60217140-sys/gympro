<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $datos['titulo_periodo'] }} - GymPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 py-8 px-4 font-sans">

    <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl p-8 sm:p-10 border border-slate-200">

        <div class="no-print flex justify-between items-center mb-6 pb-4 border-b border-slate-200">
            <a href="{{ route('informes.index') }}" class="text-xs font-extrabold text-slate-600 hover:text-slate-900">
                ← Volver a Informes y Estadísticas
            </a>
            <button onclick="window.print()"
                    class="px-5 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs shadow-md cursor-pointer">
                🖨️ Guardar como PDF / Imprimir
            </button>
        </div>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b-2 border-slate-800 pb-5">
            <div>
                <h1 class="text-3xl font-black text-indigo-600 tracking-tight">GymPro</h1>
                <p class="text-xs font-extrabold text-slate-500 uppercase mt-0.5">GIMNASIO & CENTRO DE ENTRENAMIENTO · RUC: 20600000001</p>
            </div>
            <div class="text-left sm:text-right mt-3 sm:mt-0">
                <p class="text-sm font-black text-slate-900">{{ $datos['titulo_periodo'] }}</p>
                <p class="text-xs font-semibold text-slate-500">Periodo: {{ $datos['inicio'] }} al {{ $datos['fin'] }}</p>
                <p class="text-[11px] text-slate-400">Generado: {{ now()->format('d/m/Y H:i A') }}</p>
            </div>
        </div>

        <div class="mt-6">
            <h2 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-3">1. Resumen Financiero por Medio de Pago</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-100">
                    <p class="text-[10px] font-extrabold text-indigo-600 uppercase">TOTAL RECAUDADO</p>
                    <p class="text-xl font-black text-indigo-900 mt-1">S/ {{ number_format($datos['total_ingresos'], 2) }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100">
                    <p class="text-[10px] font-extrabold text-emerald-700 uppercase">EFECTIVO</p>
                    <p class="text-xl font-black text-emerald-900 mt-1">S/ {{ number_format($datos['total_efectivo'], 2) }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-purple-50 border border-purple-100">
                    <p class="text-[10px] font-extrabold text-purple-700 uppercase">YAPE / PLIN</p>
                    <p class="text-xl font-black text-purple-900 mt-1">S/ {{ number_format($datos['total_yape'], 2) }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-sky-50 border border-sky-100">
                    <p class="text-[10px] font-extrabold text-sky-700 uppercase">TARJETA</p>
                    <p class="text-xl font-black text-sky-900 mt-1">S/ {{ number_format($datos['total_tarjeta'], 2) }}</p>
                </div>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="border border-slate-200 rounded-2xl p-4">
                <h3 class="text-xs font-black uppercase text-slate-600 mb-3">2. Ingresos por Unidad de Negocio</h3>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="font-bold text-slate-600">Membresías ({{ $datos['cant_membresias'] }}):</span>
                        <span class="font-black text-slate-900">S/ {{ number_format($datos['ingresos_membresias'], 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-bold text-slate-600">Pases Diarios ({{ $datos['cant_pases'] }}):</span>
                        <span class="font-black text-slate-900">S/ {{ number_format($datos['ingresos_pases'], 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-bold text-slate-600">Tienda POS ({{ $datos['cant_ventas_pos'] }}):</span>
                        <span class="font-black text-slate-900">S/ {{ number_format($datos['ingresos_pos'], 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="border border-slate-200 rounded-2xl p-4">
                <h3 class="text-xs font-black uppercase text-slate-600 mb-3">3. Indicadores Operativos</h3>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="font-bold text-slate-600">Total Comprobantes Emitidos:</span>
                        <span class="font-black text-slate-900">{{ $datos['total_operaciones'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-bold text-slate-600">Asistencias Registradas:</span>
                        <span class="font-black text-slate-900">{{ $datos['total_asistencias'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-bold text-slate-600">Nuevos Socios Inscritos:</span>
                        <span class="font-black text-slate-900">{{ $datos['nuevos_socios'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <h2 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-3">4. Detalle de Operaciones del Periodo</h2>
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b-2 border-slate-300 text-[10px] font-black uppercase text-slate-500">
                        <th class="py-2 px-2">Boleta</th>
                        <th class="py-2 px-2">Fecha / Hora</th>
                        <th class="py-2 px-2">Cliente / Concepto</th>
                        <th class="py-2 px-2">Medio Pago</th>
                        <th class="py-2 px-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($datos['ventas'] as $v)
                        <tr>
                            <td class="py-2 px-2 font-mono font-bold text-slate-600">
                                {{ $v->numero_boleta ?? ('B001-' . str_pad($v->id, 6, '0', STR_PAD_LEFT)) }}
                            </td>
                            <td class="py-2 px-2 text-slate-500">
                                {{ \Carbon\Carbon::parse($v->created_at)->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-2 px-2 font-bold text-slate-800">{{ $v->cliente_nombre ?? 'Venta POS' }}</td>
                            <td class="py-2 px-2 text-[11px] font-semibold text-slate-600 uppercase">{{ $v->medio_pago }}</td>
                            <td class="py-2 px-2 text-right font-black text-slate-900">S/ {{ number_format($v->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400 font-bold">
                                No se registraron operaciones en este periodo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-10 pt-6 border-t border-dashed border-slate-300 flex justify-between text-[11px] text-slate-500 font-bold">
            <span>Responsable: {{ auth()->user()->name ?? 'Administración' }}</span>
            <span>Firma y Sello: ___________________________</span>
        </div>
    </div>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</body>
</html>
