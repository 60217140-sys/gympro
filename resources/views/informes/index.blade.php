<x-app-layout>
    <div class="max-w-7xl mx-auto py-8 px-4 space-y-6">

        <div class="bg-slate-700/85 backdrop-blur-md rounded-3xl p-6 text-white shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-600/30 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="text-xs bg-indigo-500/30 text-indigo-200 px-3 py-1 rounded-full font-bold">Módulo Analítico</span>
                <h1 class="text-2xl font-extrabold mt-1">Informes y Estadísticas</h1>
                <p class="text-xs text-slate-300 mt-0.5">Reportes diarios, cierre mensual y exportación directa a PDF</p>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('informes.pdf', ['tipo' => 'dia', 'fecha' => $fechaDia]) }}" target="_blank"
                   class="px-4 py-2.5 rounded-2xl bg-rose-500 hover:bg-rose-600 text-white font-extrabold text-xs shadow-md transition-all flex items-center gap-2">
                    📄 PDF Informe del Día
                </a>

                <a href="{{ route('informes.pdf', ['tipo' => 'mes', 'mes' => $mesSeleccionado]) }}" target="_blank"
                   class="px-4 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-xs shadow-md transition-all flex items-center gap-2">
                    📊 PDF Informe Mensual
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('informes.index') }}"
              class="bg-slate-100 rounded-3xl p-5 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-xs font-extrabold text-slate-600 mb-1.5">📅 Seleccionar Día</label>
                <input type="date" name="fecha" value="{{ $fechaDia }}"
                       class="w-full rounded-2xl border-slate-200 bg-white text-xs font-bold text-slate-800 px-4 py-2.5">
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-600 mb-1.5">🗓️ Seleccionar Mes</label>
                <input type="month" name="mes" value="{{ $mesSeleccionado }}"
                       class="w-full rounded-2xl border-slate-200 bg-white text-xs font-bold text-slate-800 px-4 py-2.5">
            </div>

            <div>
                <button type="submit"
                        class="w-full py-2.5 px-5 rounded-2xl bg-slate-800 hover:bg-slate-900 text-white font-extrabold text-xs shadow-sm transition-all cursor-pointer">
                    🔍 Actualizar Estadísticas
                </button>
            </div>
        </form>

        <div class="space-y-4">
            <div class="flex items-center justify-between px-1">
                <h2 class="text-sm font-black text-slate-800 uppercase tracking-wide">
                    📌 Estadísticas del Día ({{ \Carbon\Carbon::parse($fechaDia)->format('d/m/Y') }})
                </h2>
                <a href="{{ route('informes.pdf', ['tipo' => 'dia', 'fecha' => $fechaDia]) }}" target="_blank"
                   class="text-xs font-extrabold text-rose-600 hover:underline">
                    Descargar / Imprimir PDF del Día →
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-slate-100 rounded-3xl p-5 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff]">
                    <p class="text-[11px] font-extrabold uppercase text-slate-400">INGRESOS DEL DÍA</p>
                    <p class="text-2xl font-black text-indigo-600 mt-1">S/ {{ number_format($datosDia['total_ingresos'], 2) }}</p>
                    <p class="text-[11px] font-bold text-emerald-600 mt-1">{{ $datosDia['total_operaciones'] }} boletas emitidas</p>
                </div>

                <div class="bg-slate-100 rounded-3xl p-5 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff]">
                    <p class="text-[11px] font-extrabold uppercase text-slate-400">MEMBRESÍAS COBRADAS</p>
                    <p class="text-2xl font-black text-slate-800 mt-1">S/ {{ number_format($datosDia['ingresos_membresias'], 2) }}</p>
                    <p class="text-[11px] font-bold text-slate-500 mt-1">{{ $datosDia['cant_membresias'] }} renovaciones</p>
                </div>

                <div class="bg-slate-100 rounded-3xl p-5 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff]">
                    <p class="text-[11px] font-extrabold uppercase text-slate-400">VENTAS POS & PASES</p>
                    <p class="text-2xl font-black text-slate-800 mt-1">
                        S/ {{ number_format($datosDia['ingresos_pos'] + $datosDia['ingresos_pases'], 2) }}
                    </p>
                    <p class="text-[11px] font-bold text-slate-500 mt-1">
                        {{ $datosDia['cant_ventas_pos'] }} POS · {{ $datosDia['cant_pases'] }} pases día
                    </p>
                </div>

                <div class="bg-slate-100 rounded-3xl p-5 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff]">
                    <p class="text-[11px] font-extrabold uppercase text-slate-400">ASISTENCIAS & NUEVOS</p>
                    <p class="text-2xl font-black text-emerald-600 mt-1">{{ $datosDia['total_asistencias'] }} ingresos</p>
                    <p class="text-[11px] font-bold text-indigo-600 mt-1">+{{ $datosDia['nuevos_socios'] }} socios nuevos</p>
                </div>
            </div>
        </div>

        <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-4">
                <div>
                    <span class="text-[10px] font-black uppercase bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full">
                        Consolidado Mensual
                    </span>
                    <h2 class="text-lg font-black text-slate-800 mt-1">
                        {{ $datosMes['titulo_periodo'] }}
                    </h2>
                </div>

                <a href="{{ route('informes.pdf', ['tipo' => 'mes', 'mes' => $mesSeleccionado]) }}" target="_blank"
                   class="px-4 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs shadow-sm transition-all">
                    📄 Generar PDF Mensual Completo
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-4 border border-slate-200/70">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase">TOTAL RECAUDADO MES</p>
                    <p class="text-xl font-black text-indigo-600 mt-1">S/ {{ number_format($datosMes['total_ingresos'], 2) }}</p>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-slate-200/70">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase">💵 EFECTIVO MES</p>
                    <p class="text-xl font-black text-emerald-600 mt-1">S/ {{ number_format($datosMes['total_efectivo'], 2) }}</p>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-slate-200/70">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase">📱 YAPE / PLIN MES</p>
                    <p class="text-xl font-black text-purple-600 mt-1">S/ {{ number_format($datosMes['total_yape'], 2) }}</p>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-slate-200/70">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase">💳 TARJETA MES</p>
                    <p class="text-xl font-black text-sky-600 mt-1">S/ {{ number_format($datosMes['total_tarjeta'], 2) }}</p>
                </div>
            </div>

            @if($datosMes['top_productos']->count() > 0)
                <div class="bg-white rounded-2xl p-4 border border-slate-200/70">
                    <h3 class="text-xs font-black text-slate-700 uppercase mb-3">🏆 Productos Más Vendidos del Mes</h3>
                    <div class="divide-y divide-slate-100 text-xs">
                        @foreach($datosMes['top_productos'] as $tp)
                            <div class="py-2 flex justify-between items-center">
                                <span class="font-extrabold text-slate-800">{{ $tp->nombre }}</span>
                                <div class="flex items-center gap-4">
                                    <span class="font-bold text-slate-500">{{ $tp->unidades }} unid.</span>
                                    <span class="font-black text-indigo-600">S/ {{ number_format($tp->recaudado, 2) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
