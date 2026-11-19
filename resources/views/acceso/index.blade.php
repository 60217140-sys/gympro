<x-app-layout>
    <div class="space-y-6 max-w-7xl mx-auto pb-12">

        <!-- Encabezado Superior -->
        <div class="bg-slate-700/85 backdrop-blur-md rounded-3xl p-6 text-white shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-600/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs bg-indigo-500/30 text-indigo-200 px-3 py-1 rounded-full font-bold">Módulo de Control</span>
                <h1 class="text-2xl font-extrabold mt-1">Dashboard de Socios & Clientes</h1>
                <p class="text-xs text-slate-300 mt-0.5">Monitoreo de ingresos y registros del turno actual</p>
            </div>

            <div class="flex items-center gap-3">
                <span class="bg-slate-800/80 text-slate-200 px-4 py-2 rounded-2xl text-xs font-extrabold border border-slate-600/50">
                    📅 {{ now()->format('d/m/Y') }}
                </span>
                @if($cajaAbierta)
                    <span class="bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 px-4 py-2 rounded-2xl text-xs font-extrabold">
                        • Turno Activo
                    </span>
                @else
                    <span class="bg-rose-500/20 text-rose-300 border border-rose-500/40 px-4 py-2 rounded-2xl text-xs font-extrabold">
                        • Caja Cerrada
                    </span>
                @endif
            </div>
        </div>

        <!-- 4 Tarjetas KPI Dinámicas (Inician en 0 al abrir caja) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Total Accesos Hoy -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-extrabold uppercase text-slate-400 tracking-wider">TOTAL REGISTROS HOY</p>
                    <p class="text-4xl font-black text-slate-800 mt-1">{{ $totalAccesosHoy }}</p>
                    <p class="text-xs font-bold text-emerald-600 mt-1">
                        {{ $cajaAbierta ? 'Sincronizado con Caja' : 'Abra caja para iniciar' }}
                    </p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl">
                    👥
                </div>
            </div>

            <!-- Socios Activos del Turno -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-extrabold uppercase text-slate-400 tracking-wider">SOCIOS REGISTRADOS</p>
                    <p class="text-4xl font-black text-slate-800 mt-1">{{ $sociosHoyCount }}</p>
                    <p class="text-xs font-bold text-indigo-600 mt-1">{{ $pctSocios }}% del flujo</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-xl">
                    🪪
                </div>
            </div>

            <!-- Clientes Pase Día -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-extrabold uppercase text-slate-400 tracking-wider">CLIENTES (PASE DÍA)</p>
                    <p class="text-4xl font-black text-slate-800 mt-1">{{ $clientesHoyCount }}</p>
                    <p class="text-xs font-bold text-amber-600 mt-1">{{ $pctClientes }}% del flujo</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl">
                    🎟️
                </div>
            </div>

            <!-- Hora Pico -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-extrabold uppercase text-slate-400 tracking-wider">HORA PICO</p>
                    <p class="text-2xl font-black text-slate-800 mt-2">{{ $horaPico }}</p>
                    <p class="text-xs font-bold text-slate-500 mt-1">{{ $personasHoraPico }} registros en bloque</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center text-xl">
                    ⚡
                </div>
            </div>
        </div>

        <!-- Gráficos Estadísticos Reales -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Gráfico de Barras por Rango Horario -->
            <div class="lg:col-span-2 bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex flex-col justify-between">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-800">Estadísticas de Asistencia</h3>
                        <p class="text-xs text-slate-500">Distribución de registros por rango horario del turno</p>
                    </div>
                    <span class="px-3 py-1 bg-white rounded-xl text-xs font-extrabold text-slate-700 shadow-sm">Hoy</span>
                </div>

                <div class="grid grid-cols-6 gap-3 items-end h-52 pt-6 px-2">
                    @foreach($rangosHoras as $key => $rango)
                        @php
                            $alturaPct = $totalAccesosHoy > 0 ? max(8, round(($rango['count'] / $maxBar) * 100)) : 6;
                            $esPico = $rango['count'] > 0 && $rango['count'] === $personasHoraPico;
                        @endphp
                        <div class="flex flex-col items-center h-full justify-end gap-2">
                            <span class="text-[11px] font-extrabold {{ $esPico ? 'text-indigo-600' : 'text-slate-400' }}">
                                {{ $rango['count'] }}
                            </span>
                            <div style="height: {{ $alturaPct }}%;"
                                 class="w-full rounded-t-2xl transition-all duration-500 {{ $esPico ? 'bg-indigo-600 shadow-md' : ($rango['count'] > 0 ? 'bg-indigo-400' : 'bg-slate-200') }}">
                            </div>
                            <span class="text-[10px] font-bold text-slate-500">{{ $rango['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Gráfico Circular: Tipo de Usuarios -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-800">Tipo de Usuarios</h3>
                    <p class="text-xs text-slate-500">Proporción de ingresos del turno</p>
                </div>

                @php
                    $degAnual = round(($pctAnual / 100) * 360);
                    $degMensual = $degAnual + round(($pctMensual / 100) * 360);
                    $gradiente = $totalAccesosHoy > 0
                        ? "conic-gradient(#4f46e5 0deg {$degAnual}deg, #10b981 {$degAnual}deg {$degMensual}deg, #f59e0b {$degMensual}deg 360deg)"
                        : "conic-gradient(#cbd5e1 0deg 360deg)";
                @endphp

                <div class="my-6 flex justify-center">
                    <div style="background: {{ $gradiente }};" class="w-40 h-40 rounded-full flex items-center justify-center shadow-inner">
                        <div class="w-28 h-28 rounded-full bg-slate-100 flex flex-col items-center justify-center shadow-sm">
                            <span class="text-3xl font-black text-slate-800">{{ $totalAccesosHoy }}</span>
                            <span class="text-[10px] font-extrabold uppercase text-slate-400 tracking-wider">INGRESOS</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-2 text-xs font-bold">
                    <div class="flex justify-between items-center">
                        <span class="flex items-center gap-2 text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span> Socio Trimestral / Anual</span>
                        <span class="text-slate-800">{{ $pctAnual }}%</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="flex items-center gap-2 text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Socio Mensual</span>
                        <span class="text-slate-800">{{ $pctMensual }}%</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="flex items-center gap-2 text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Clientes Eventuales</span>
                        <span class="text-slate-800">{{ $pctEventual }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Registros Recientes del Turno -->
        <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-extrabold text-slate-800">Últimos Registros del Turno</h3>
                <span class="text-xs font-bold text-slate-500">{{ $registros->count() }} movimientos</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase text-slate-400">
                            <th class="py-3 px-4">Usuario</th>
                            <th class="py-3 px-4">Tipo</th>
                            <th class="py-3 px-4">DNI</th>
                            <th class="py-3 px-4">Hora</th>
                            <th class="py-3 px-4">Plan / Concepto</th>
                            <th class="py-3 px-4 text-right">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70 text-xs">
                        @forelse($registros as $reg)
                            <tr class="hover:bg-white/60 transition-colors">
                                <td class="py-3 px-4 font-extrabold text-slate-800 flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-black text-[11px]">
                                        {{ $reg->iniciales }}
                                    </span>
                                    {{ $reg->nombre }}
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full font-extrabold text-[10px] {{ $reg->tipo === 'Socio' ? 'bg-indigo-100 text-indigo-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $reg->tipo }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-600">{{ $reg->dni }}</td>
                                <td class="py-3 px-4 font-bold text-slate-600">{{ $reg->hora }}</td>
                                <td class="py-3 px-4 font-semibold text-slate-600">{{ $reg->plan }}</td>
                                <td class="py-3 px-4 text-right">
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 font-extrabold text-[10px]">
                                        ✓ Activo
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400 font-bold">
                                    No hay registros en el turno actual. Todo inicia en 0 al abrir caja.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>