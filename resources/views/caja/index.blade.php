<x-app-layout>
    <div x-data="cajaLive()" x-init="initData()" class="space-y-6">
        
        <!-- Header Principal -->
        <div class="bg-slate-700/80 backdrop-blur-md rounded-3xl p-6 text-white shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-600/30 flex justify-between items-center">
            <div>
                <span class="text-xs bg-indigo-500/30 text-indigo-200 px-3 py-1 rounded-full font-bold">Módulo Financiero</span>
                <h1 class="text-2xl font-extrabold mt-1">Control & Arqueo de Caja del Día</h1>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-xs font-bold px-3 py-1.5 rounded-full" :class="caja.estado === 'abierta' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/20 text-rose-300 border border-rose-500/30'">
                    • Estado: <span x-text="caja.estado ? caja.estado.toUpperCase() : 'CERRADA'"></span>
                </span>
                <button @click="fetchData()" class="bg-slate-800 hover:bg-slate-900 text-white p-2.5 rounded-2xl text-xs font-bold transition-all shadow-md flex items-center gap-1">
                    🔄 Actualizar
                </button>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-2xl shadow-sm font-bold text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-700 p-4 rounded-2xl shadow-sm font-bold text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div x-show="!enHorario" class="bg-amber-100 border-l-4 border-amber-500 text-amber-800 p-4 rounded-2xl shadow-sm font-bold text-xs">
            ⚠️ La apertura de caja solo está disponible en el horario operacional de 06:00 AM a 10:00 PM.
        </div>

        <!-- Tarjetas de Métricas KPI -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            
            <!-- KPI 1: Monto de Apertura -->
            <div class="bg-slate-100 p-6 rounded-3xl shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80">
                <div class="flex justify-between items-center text-slate-500 mb-2">
                    <span class="text-xs font-extrabold uppercase tracking-wider">Monto Apertura</span>
                    <span class="p-2 bg-indigo-100 text-indigo-600 rounded-xl text-sm">🔑</span>
                </div>
                <p class="text-3xl font-black text-slate-800">S/ <span x-text="caja.monto_apertura.toFixed(2)"></span></p>
                <span class="text-[11px] text-slate-400 font-bold">Fondo inicial ingresado</span>
            </div>

            <!-- KPI 2: Total en Sistema (Apertura + Ventas) -->
            <div class="bg-slate-100 p-6 rounded-3xl shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80">
                <div class="flex justify-between items-center text-slate-500 mb-2">
                    <span class="text-xs font-extrabold uppercase tracking-wider">Total en Sistema</span>
                    <span class="p-2 bg-emerald-100 text-emerald-600 rounded-xl text-sm">💵</span>
                </div>
                <p class="text-3xl font-black text-emerald-600">S/ <span x-text="caja.total_sistema.toFixed(2)"></span></p>
                <span class="text-[11px] text-emerald-600 font-bold">Apertura + Cobros del Día</span>
            </div>

            <!-- KPI 3: Venta Total del Día & Diferencia -->
            <div class="bg-slate-100 p-6 rounded-3xl shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80">
                <div class="flex justify-between items-center text-slate-500 mb-2">
                    <span class="text-xs font-extrabold uppercase tracking-wider">Ventas del Día</span>
                    <span class="p-2 bg-amber-100 text-amber-600 rounded-xl text-sm">⚖️</span>
                </div>
                <p class="text-3xl font-black text-slate-800">
                    S/ <span x-text="caja.ventas_total.toFixed(2)"></span>
                </p>
                <span class="text-[11px] font-bold" :class="diferenciaCalculada >= 0 ? 'text-slate-500' : 'text-rose-600'">
                    Dif. Físico vs Sistema: S/ <span x-text="diferenciaCalculada.toFixed(2)"></span>
                </span>
            </div>

        </div>

        <!-- Desglose de Ventas por Método de Pago -->
        <div class="bg-slate-100 p-4 rounded-3xl shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 grid grid-cols-3 gap-4 text-center">
            <div class="bg-white/80 p-3 rounded-2xl border border-slate-200">
                <p class="text-[10px] font-extrabold text-slate-400 uppercase">💵 Efectivo Total</p>
                <p class="text-lg font-black text-slate-800">S/ <span x-text="caja.total_efectivo.toFixed(2)"></span></p>
            </div>
            <div class="bg-white/80 p-3 rounded-2xl border border-slate-200">
                <p class="text-[10px] font-extrabold text-slate-400 uppercase">💳 Tarjeta Total</p>
                <p class="text-lg font-black text-indigo-600">S/ <span x-text="caja.total_tarjeta.toFixed(2)"></span></p>
            </div>
            <div class="bg-white/80 p-3 rounded-2xl border border-slate-200">
                <p class="text-[10px] font-extrabold text-slate-400 uppercase">📱 Yape / Plin Total</p>
                <p class="text-lg font-black text-emerald-600">S/ <span x-text="caja.total_yape.toFixed(2)"></span></p>
            </div>
        </div>

        <!-- FORMULARIO 1: APERTURA DE CAJA -->
        <div x-show="caja.estado === 'cerrada'" class="bg-slate-100 p-6 rounded-3xl shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80">
            <h3 class="font-extrabold text-slate-800 text-base mb-4 flex items-center gap-2">
                🔓 Abrir Caja del Día
            </h3>

            <form action="{{ route('caja.abrir') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                @csrf
                <div class="md:col-span-2 space-y-1">
                    <label class="block text-xs font-extrabold uppercase text-slate-500 tracking-wider">Monto Inicial de Apertura en Efectivo (S/)</label>
                    <input type="number" step="0.01" name="monto_apertura" placeholder="0.00" class="w-full bg-white border-slate-200 rounded-2xl text-sm font-bold focus:ring-indigo-500 p-3" :disabled="!enHorario" required>
                </div>

                <button type="submit" :disabled="!enHorario" class="w-full bg-emerald-500 hover:bg-emerald-600 disabled:bg-slate-300 text-white font-extrabold py-3.5 rounded-2xl shadow-lg transition-all text-sm">
                    🔓 Abrir Caja
                </button>
            </form>
        </div>

        <!-- FORMULARIO 2: ARQUEO Y CIERRE DE CAJA -->
        <div x-show="caja.estado === 'abierta'" class="bg-slate-100 p-6 rounded-3xl shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80">
            <h3 class="font-extrabold text-slate-800 text-base mb-4 flex items-center gap-2">
                🔒 Realizar Arqueo y Cierre de Caja
            </h3>

            <form action="{{ route('caja.cerrar') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                @csrf
                <div class="md:col-span-2 space-y-1">
                    <label class="block text-xs font-extrabold uppercase text-slate-500 tracking-wider">Monto Real en Físico/Efectivo Contado (S/)</label>
                    <input type="number" step="0.01" name="monto_real" x-model="montoFisico" placeholder="0.00" class="w-full bg-white border-slate-200 rounded-2xl text-sm font-bold focus:ring-indigo-500 p-3" required>
                </div>

                <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-extrabold py-3.5 rounded-2xl shadow-lg transition-all text-sm">
                    🔒 Realizar Cierre de Caja
                </button>
            </form>
        </div>

        <!-- Tabla de Ventas de Almacén (POS) con Fecha e Historial Limpio -->
        <div class="bg-slate-100 p-6 rounded-3xl shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 space-y-4">
            <div class="flex justify-between items-center">
                <h3 class="font-extrabold text-slate-800 text-sm flex items-center gap-2">
                    🛍️ Ventas de Almacén (POS)
                </h3>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-xl" x-text="ventas.length + ' ventas'"></span>
            </div>

            <div class="max-h-72 overflow-y-auto pr-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-300 text-slate-400 text-[10px] uppercase font-extrabold">
                            <th class="pb-2">Folio</th>
                            <th class="pb-2">Fecha y Hora</th>
                            <th class="pb-2">Cliente</th>
                            <th class="pb-2">Método Pago</th>
                            <th class="pb-2 text-right">Monto Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-xs font-semibold">
                        <template x-for="v in ventas" :key="v.id">
                            <tr class="hover:bg-white/60 transition-all">
                                <td class="py-2.5 font-mono font-bold text-indigo-600" x-text="'#B001-' + String(v.id).padStart(6, '0')"></td>
                                <td class="py-2.5 text-slate-500" x-text="v.fecha"></td>
                                <td class="py-2.5 text-slate-800" x-text="v.cliente_nombre"></td>
                                <td class="py-2.5">
                                    <span class="uppercase text-[10px] font-bold px-2 py-0.5 rounded-full" 
                                          :class="{
                                            'bg-emerald-100 text-emerald-700': v.medio_pago === 'efectivo',
                                            'bg-indigo-100 text-indigo-700': v.medio_pago === 'tarjeta',
                                            'bg-amber-100 text-amber-700': v.medio_pago === 'yape_plin'
                                          }"
                                          x-text="v.medio_pago">
                                    </span>
                                </td>
                                <td class="py-2.5 text-right font-black text-slate-800" x-text="'S/ ' + parseFloat(v.total).toFixed(2)"></td>
                            </tr>
                        </template>
                        <tr x-show="ventas.length === 0">
                            <td colspan="5" class="py-6 text-center text-slate-400 text-xs">No hay ventas registradas en esta sesión de caja.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        function cajaLive() {
            return {
                caja: {
                    estado: '{{ $caja->estado ?? "cerrada" }}',
                    monto_apertura: {{ (float)($caja->monto_apertura ?? 0) }},
                    total_sistema: {{ (float)($caja->total_sistema ?? 0) }},
                    ventas_total: 0,
                    total_efectivo: 0,
                    total_tarjeta: 0,
                    total_yape: 0
                },
                enHorario: true,
                montoFisico: 0,
                ventas: [],
                pagos: [],
                timer: null,

                get diferenciaCalculada() {
                    if (!this.montoFisico || this.montoFisico == 0) return 0;
                    return parseFloat(this.montoFisico) - this.caja.total_sistema;
                },

              async fetchData() {
    try {
        const res = await fetch("{{ route('caja.data') }}?t=" + Date.now(), {
            cache: 'no-store'
        });
        const data = await res.json();
        this.caja.estado = data.estado;
        this.caja.monto_apertura = parseFloat(data.monto_apertura || 0);
        this.caja.total_sistema = parseFloat(data.total_sistema || 0);
        this.caja.ventas_total = parseFloat(data.ventas_total || 0);
        this.caja.total_efectivo = parseFloat(data.total_efectivo || 0);
        this.caja.total_tarjeta = parseFloat(data.total_tarjeta || 0);
        this.caja.total_yape = parseFloat(data.total_yape || 0);
        this.enHorario = data.en_horario;
        this.ventas = data.ventas || [];
        this.pagos = data.pagos || [];
    } catch (e) {
        console.error("Error al actualizar datos de caja", e);
    }
},

                initData() {
                    this.fetchData();
                    this.timer = setInterval(() => {
                        this.fetchData();
                    }, 5000);
                }
            }
        }
    </script>
</x-app-layout>