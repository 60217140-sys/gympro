<x-app-layout>
    <div class="space-y-6 max-w-7xl mx-auto pb-12">

        <!-- Banner de Bienvenida -->
        <div class="bg-slate-700/85 backdrop-blur-md rounded-3xl p-7 text-white shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-600/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs bg-indigo-500/30 text-indigo-200 px-3 py-1 rounded-full font-bold">Panel Principal</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold mt-2">
                    ¡Hola, {{ auth()->user()->name ?? 'Recepcionista' }}!
                </h1>
                <p class="text-xs text-slate-300 mt-1">Monitoreo global de operaciones en GymPro.</p>
            </div>

            <a href="{{ route('acceso.index') }}"
               class="inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs px-5 py-3 rounded-2xl shadow-lg transition-all">
                ✓ Ver Socios & Clientes
            </a>
        </div>

        <!-- 4 Tarjetas KPI Dinámicas (Inician en 0 al abrir caja) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Socios del Turno -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-extrabold uppercase text-slate-400 tracking-wider">SOCIOS DEL TURNO</p>
                    <p class="text-3xl font-black text-slate-800 mt-1">{{ $sociosActivosTurno }}</p>
                    <p class="text-xs font-bold text-emerald-600 mt-1">
                        {{ $cajaAbierta ? 'Renovaciones / Altas' : 'Caja cerrada' }}
                    </p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl">
                    👥
                </div>
            </div>

            <!-- Ingresos Hoy -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-extrabold uppercase text-slate-400 tracking-wider">INGRESOS HOY</p>
                    <p class="text-3xl font-black text-slate-800 mt-1">S/ {{ number_format($ingresosHoy, 2) }}</p>
                    <p class="text-xs font-bold text-slate-500 mt-1">En caja del día</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl">
                    💵
                </div>
            </div>

            <!-- Registros / Asistencias Hoy -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-extrabold uppercase text-slate-400 tracking-wider">MOVIMIENTOS HOY</p>
                    <p class="text-3xl font-black text-slate-800 mt-1">{{ $asistenciasHoy }}</p>
                    <p class="text-xs font-bold text-emerald-600 mt-1">Socios y pases diarios</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl">
                    🏋️
                </div>
            </div>

            <!-- Estado de Caja -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-extrabold uppercase text-slate-400 tracking-wider">ESTADO DE CAJA</p>
                    @if($cajaAbierta)
                        <p class="text-2xl font-black text-emerald-500 mt-1.5">ABIERTA</p>
                        <p class="text-xs font-bold text-slate-500 mt-1">Turno Recepción</p>
                    @else
                        <p class="text-2xl font-black text-rose-500 mt-1.5">CERRADA</p>
                        <a href="{{ route('caja.index') }}" class="text-xs font-bold text-indigo-600 hover:underline mt-1 inline-block">
                            Abrir caja ahora →
                        </a>
                    @endif
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl">
                    {{ $cajaAbierta ? '🔓' : '🔒' }}
                </div>
            </div>
        </div>

        <!-- Gráfico Semanal y Registros Recientes -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Actividad Semanal Real -->
            <div class="lg:col-span-2 bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex flex-col justify-between">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-base font-extrabold text-slate-800">Actividad Semanal</h3>
                    <span class="text-xs font-bold text-slate-400">Esta semana</span>
                </div>

                <div class="grid grid-cols-7 gap-3 items-end h-52 pt-6 px-2">
                    @foreach($diasSemana as $numDia => $info)
                        @php
                            $altura = $info['count'] > 0 ? max(15, round(($info['count'] / $maxDia) * 100)) : 8;
                            $esHoy = $numDia === $diaActual && $info['count'] > 0;
                        @endphp
                        <div class="flex flex-col items-center h-full justify-end gap-2">
                            <span class="text-[11px] font-extrabold {{ $esHoy ? 'text-indigo-600' : 'text-slate-400' }}">
                                {{ $info['count'] }}
                            </span>
                            <div style="height: {{ $altura }}%;"
                                 class="w-full rounded-t-2xl transition-all duration-500 flex items-end justify-center pb-2 {{ $esHoy ? 'bg-indigo-600 text-white shadow-md' : ($info['count'] > 0 ? 'bg-indigo-300 text-slate-700' : 'bg-slate-200 text-slate-500') }}">
                                <span class="text-[10px] font-extrabold">{{ $info['label'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Registros Recientes del Turno -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex flex-col">
                <h3 class="text-base font-extrabold text-slate-800 mb-4">Registros Recientes</h3>

                <div class="space-y-3 flex-1">
                    @forelse($ultimosAccesos as $item)
                        <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-200/70 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-black text-xs shrink-0">
                                    {{ $item->iniciales }}
                                </div>
                                <div class="truncate">
                                    <p class="text-xs font-extrabold text-slate-800 truncate">{{ $item->nombre }}</p>
                                    <p class="text-[11px] font-semibold text-slate-400 truncate">{{ $item->plan }}</p>
                                </div>
                            </div>

                            <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 font-extrabold text-[10px] shrink-0">
                                Activo
                            </span>
                        </div>
                    @empty
                        <div class="h-full flex items-center justify-center text-center py-10">
                            <p class="text-xs font-bold text-slate-400">
                                Sin movimientos en el turno.<br>Todo inicia en 0 al abrir caja.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
</x-app-layout>