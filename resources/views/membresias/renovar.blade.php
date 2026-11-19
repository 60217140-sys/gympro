<x-app-layout>
    <div class="max-w-6xl mx-auto py-8 px-4 space-y-6">

        @if (session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-2xl shadow-sm font-bold text-xs">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-800 p-4 rounded-2xl shadow-sm font-bold text-xs">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-700 p-4 rounded-2xl text-xs font-bold">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Encabezado Principal -->
        <div class="bg-slate-700/85 backdrop-blur-md rounded-3xl p-6 text-white shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-600/30 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-xs bg-indigo-500/30 text-indigo-200 px-3 py-1 rounded-full font-bold">Módulo de Recepción</span>
                <h1 class="text-2xl font-extrabold mt-1">Renovar Membresía & Accesos</h1>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <button type="button" onclick="document.getElementById('modalSocioRapido').classList.remove('hidden')"
                        class="px-4 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-xs shadow-md transition-all cursor-pointer">
                    + Nuevo Socio
                </button>

                <button type="button" onclick="document.getElementById('modalPaseDiario').classList.remove('hidden')"
                        class="px-4 py-2.5 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs shadow-md transition-all cursor-pointer">
                    ⚡ Registrar Cliente (Pase Diario)
                </button>
            </div>
        </div>

        <!-- Formulario Principal de Renovación -->
        <form action="{{ route('membresias.renovar.store') }}" method="POST" id="formRenovarMembresia" class="space-y-6">
            @csrf

            <!-- Paso 1: Seleccionar Socio y Fecha de Inicio -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 space-y-4">
                <h2 class="text-sm font-black text-slate-800 flex items-center gap-2">
                    <span>👤</span> 1. Seleccionar Socio & Fecha de Inicio
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-extrabold text-slate-600 mb-1.5">Socio Registrado *</label>
                        <select name="socio_id" required
                                class="w-full rounded-2xl border-slate-200 bg-white text-slate-800 font-bold text-xs px-4 py-3">
                            <option value="">-- Buscar o seleccionar socio --</option>
                            @foreach($socios as $socio)
                                <option value="{{ $socio->id }}" {{ (old('socio_id', session('nuevo_socio_id')) == $socio->id) ? 'selected' : '' }}>
                                    {{ $socio->dni }} — {{ $socio->nombres }} {{ $socio->apellidos }} ({{ strtoupper($socio->estado ?? 'INACTIVO') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-600 mb-1.5">Fecha de Inicio *</label>
                        <input type="date" name="fecha_inicio" value="{{ old('fecha_inicio', now()->toDateString()) }}" required
                               class="w-full rounded-2xl border-slate-200 bg-white text-slate-800 font-bold text-xs px-4 py-3">
                    </div>
                </div>
            </div>

            <!-- Paso 2: Seleccionar Plan de Membresía (Tarjetas Mejoradas con Ahorro y Diferenciación) -->
            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-1">
                    <h2 class="text-sm font-black text-slate-800 flex items-center gap-2">
                        <span>⚡</span> 2. Seleccionar Plan de Membresía
                    </h2>
                    <span id="textoVencimientoPlan" class="text-xs font-extrabold text-indigo-600 bg-indigo-50 px-3.5 py-1 rounded-full border border-indigo-100">
                        📅 Vencimiento estimado: {{ now()->addDays($planes->first()->duracion_dias ?? 30)->format('d/m/Y') }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                    @foreach($planes as $index => $plan)
                        @php
                            $dias = $plan->duracion_dias ?? 30;
                            $esTrimestral = $dias >= 85 && $dias <= 95;
                            $esAnual = $dias >= 360;
                            $precioMensualRef = 100;
                            $meses = max(1, round($dias / 30));
                            $ahorro = ($precioMensualRef * $meses) - $plan->precio;
                        @endphp

                        <label class="cursor-pointer group relative">
                            <input type="radio" name="plan_id" value="{{ $plan->id }}"
                                   data-precio="{{ $plan->precio }}"
                                   data-dias="{{ $dias }}"
                                   onchange="actualizarTotalPlan({{ $plan->precio }}, {{ $dias }})"
                                   {{ (old('plan_id') == $plan->id || ($index === 0 && !old('plan_id'))) ? 'checked' : '' }}
                                   class="peer sr-only" required>

                            @if($esTrimestral)
                                <span class="absolute -top-3 left-1/2 -translate-x-1/2 z-10 bg-gradient-to-r from-indigo-600 to-violet-600 text-white text-[10px] font-black uppercase tracking-wider px-3.5 py-1 rounded-full shadow-md">
                                    🔥 Más Popular
                                </span>
                            @elseif($esAnual)
                                <span class="absolute -top-3 left-1/2 -translate-x-1/2 z-10 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-[10px] font-black uppercase tracking-wider px-3.5 py-1 rounded-full shadow-md">
                                    ⭐ Mejor Ahorro
                                </span>
                            @endif

                            <div class="bg-slate-100/90 peer-checked:bg-white rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border-2 border-transparent peer-checked:border-indigo-600 peer-checked:-translate-y-1 transition-all duration-200 h-full flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-black uppercase {{ $esAnual ? 'bg-amber-100 text-amber-700' : 'bg-indigo-100 text-indigo-700' }} px-3 py-1 rounded-full">
                                            {{ $dias }} DÍAS
                                        </span>

                                        <div class="w-6 h-6 rounded-full border-2 border-slate-300 flex items-center justify-center text-xs font-black text-transparent bg-white shadow-inner check-circulo">
                                            ✓
                                        </div>
                                    </div>

                                    <h3 class="text-xl font-black text-slate-800 mt-3.5">{{ $plan->nombre }}</h3>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $plan->descripcion ?? 'Acceso ilimitado a zona de pesas, cardio y musculación.' }}
                                    </p>

                                    <ul class="mt-4 space-y-2 text-xs text-slate-600 font-semibold">
                                        <li class="flex items-center gap-2">
                                            <span class="text-emerald-500 font-black">✓</span> Acceso Libre 06:00 - 22:00
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <span class="text-emerald-500 font-black">✓</span> Evaluación Física Inicial
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <span class="text-emerald-500 font-black">✓</span> Lockers y Duchas
                                        </li>
                                        @if($esTrimestral)
                                            <li class="flex items-center gap-2 text-indigo-700 font-extrabold">
                                                <span class="text-indigo-600 font-black">★</span> 1 Pase de Invitado al mes
                                            </li>
                                        @elseif($esAnual)
                                            <li class="flex items-center gap-2 text-amber-700 font-extrabold">
                                                <span class="text-amber-500 font-black">★</span> Congelamiento hasta 30 días
                                            </li>
                                            <li class="flex items-center gap-2 text-amber-700 font-extrabold">
                                                <span class="text-amber-500 font-black">★</span> Invitados gratis los viernes
                                            </li>
                                        @endif
                                    </ul>
                                </div>

                                <div class="pt-4 mt-5 border-t border-slate-200/80">
                                    @if($ahorro > 0)
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-[10px] font-extrabold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-lg">
                                                Ahorras S/ {{ number_format($ahorro, 2) }}
                                            </span>
                                            <span class="text-[10px] font-bold text-slate-400">
                                                S/ {{ number_format($plan->precio / $meses, 2) }}/mes
                                            </span>
                                        </div>
                                    @endif

                                    <div class="flex items-baseline justify-between">
                                        <span class="text-[11px] font-extrabold uppercase text-slate-400">PRECIO TOTAL</span>
                                        <span class="text-2xl font-black text-slate-900">S/ {{ number_format($plan->precio, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Paso 3: Confirmar Método de Pago (Simple o Mixto) -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 space-y-5">
                <h2 class="text-sm font-black text-slate-800 flex items-center gap-2">
                    <span>💳</span> 3. Confirmar Método de Pago
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="medio_pago" value="efectivo" checked onchange="toggleMixtoMembresia()" class="peer sr-only">
                        <div class="bg-white p-4 rounded-2xl border-2 border-slate-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/40 text-center font-extrabold text-xs text-slate-800 shadow-sm transition-all">
                            💵 Efectivo
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="medio_pago" value="tarjeta" onchange="toggleMixtoMembresia()" class="peer sr-only">
                        <div class="bg-white p-4 rounded-2xl border-2 border-slate-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/40 text-center font-extrabold text-xs text-slate-800 shadow-sm transition-all">
                            💳 Tarjeta (Débito/Crédito)
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="medio_pago" value="yape_plin" onchange="toggleMixtoMembresia()" class="peer sr-only">
                        <div class="bg-white p-4 rounded-2xl border-2 border-slate-200 peer-checked:border-amber-400 peer-checked:bg-amber-50/40 text-center font-extrabold text-xs text-slate-800 shadow-sm transition-all">
                            📱 Yape / Plin
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="medio_pago" value="mixto" onchange="toggleMixtoMembresia()" class="peer sr-only">
                        <div class="bg-white p-4 rounded-2xl border-2 border-slate-200 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/50 text-center font-extrabold text-xs text-slate-800 shadow-sm transition-all">
                            🔀 Pago Mixto
                        </div>
                    </label>
                </div>

                <!-- Panel Desplegable de Pago Mixto -->
                <div id="panelMixtoMembresia" class="hidden p-4 rounded-2xl bg-indigo-50/90 border border-indigo-200 space-y-3">
                    <div class="flex flex-wrap justify-between items-center gap-2">
                        <p class="text-xs font-extrabold text-indigo-900">🔀 Dividir cobro entre Efectivo y Yape/Plin o Tarjeta:</p>
                        <span id="msgCuadreMembresia" class="text-[11px] font-extrabold text-emerald-600">✔ Montos cuadrados</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Monto Efectivo (S/)</label>
                            <input type="number" step="0.10" min="0" name="monto_efectivo" id="memMontoEf"
                                   oninput="recalcularMixtoMembresia('ef')"
                                   class="w-full rounded-xl border-slate-300 bg-white text-xs font-extrabold text-slate-800 px-3 py-2">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">2do Medio de Pago</label>
                            <select name="segundo_medio" id="memSegundoMedio" onchange="validarCuadreMembresia()"
                                    class="w-full rounded-xl border-slate-300 bg-white text-xs font-extrabold text-slate-800 px-3 py-2">
                                <option value="yape_plin">📱 Yape / Plin</option>
                                <option value="tarjeta">💳 Tarjeta</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Monto 2do Medio (S/)</label>
                            <input type="number" step="0.10" min="0" name="monto_segundo" id="memMontoSeg"
                                   oninput="recalcularMixtoMembresia('seg')"
                                   class="w-full rounded-xl border-slate-300 bg-white text-xs font-extrabold text-indigo-700 px-3 py-2">
                        </div>
                    </div>
                </div>

                <!-- Barra de Total y Botón Confirmar -->
                <div class="bg-white rounded-2xl p-4 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400">MONTO TOTAL A COBRAR</p>
                        <p id="montoTotalMostrar" class="text-2xl font-black text-indigo-600">
                            S/ {{ number_format($planes->first()->precio ?? 0, 2) }}
                        </p>
                    </div>

                    <button type="submit"
                            class="px-6 py-3.5 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs shadow-md transition-all cursor-pointer">
                        ⚡ Confirmar y Procesar Cobro
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- ==================== MODAL: REGISTRAR CLIENTE (PASE DIARIO) ==================== -->
    <div id="modalPaseDiario" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="text-lg font-black text-slate-800">Registrar Cliente (Pase Diario)</h3>
                <button type="button" onclick="document.getElementById('modalPaseDiario').classList.add('hidden')"
                        class="text-slate-400 hover:text-slate-600 font-black text-lg cursor-pointer">✕</button>
            </div>

            <form action="{{ route('clientes.rapido') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">DNI del Cliente</label>
                    <input type="text" name="dni" maxlength="8" required placeholder="Ej. 45892013"
                           class="w-full rounded-2xl border-slate-200 text-xs font-bold text-slate-800 px-4 py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Nombre Completo</label>
                    <input type="text" name="nombre" required placeholder="Ej. Luis Paredes"
                           class="w-full rounded-2xl border-slate-200 text-xs font-bold text-slate-800 px-4 py-2.5">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Tarifa Pase Día (S/)</label>
                        <input type="number" step="0.10" min="1" name="monto" id="modalTarifaPase" value="10.00"
                               oninput="actualizarMontoPaseModal()" required
                               class="w-full rounded-2xl border-slate-200 text-xs font-black text-slate-800 px-4 py-2.5">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Medio de Pago</label>
                        <select name="medio_pago" id="selectMedioPaseModal" onchange="toggleMixtoPaseModal()"
                                class="w-full rounded-2xl border-slate-200 text-xs font-extrabold text-slate-800 px-4 py-2.5">
                            <option value="efectivo">Efectivo</option>
                            <option value="yape_plin">Yape / Plin</option>
                            <option value="tarjeta">Tarjeta</option>
                            <option value="mixto">🔀 Pago Mixto</option>
                        </select>
                    </div>
                </div>

                <!-- Desglose Mixto Modal Pase Diario -->
                <div id="panelMixtoPaseModal" class="hidden p-3.5 rounded-2xl bg-indigo-50 border border-indigo-200 space-y-2.5">
                    <p class="text-[11px] font-extrabold text-indigo-800">Dividir pago del pase diario:</p>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 mb-1">Efectivo (S/)</label>
                            <input type="number" step="0.10" min="0" name="monto_efectivo" id="modalPaseEf"
                                   oninput="recalcularMixtoPaseModal('ef')"
                                   class="w-full rounded-xl border-slate-300 bg-white text-xs font-extrabold px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 mb-1">2do Medio</label>
                            <select name="segundo_medio" class="w-full rounded-xl border-slate-300 bg-white text-xs font-extrabold px-2 py-1.5">
                                <option value="yape_plin">Yape / Plin</option>
                                <option value="tarjeta">Tarjeta</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 mb-1">Monto 2do (S/)</label>
                            <input type="number" step="0.10" min="0" name="monto_segundo" id="modalPaseSeg"
                                   oninput="recalcularMixtoPaseModal('seg')"
                                   class="w-full rounded-xl border-slate-300 bg-white text-xs font-extrabold text-indigo-700 px-2.5 py-1.5">
                        </div>
                    </div>
                </div>

                <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('modalPaseDiario').classList.add('hidden')"
                            class="px-4 py-2.5 rounded-2xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-extrabold text-xs cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs shadow-md cursor-pointer">
                        Cobrar & Emitir Boleta
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: NUEVO SOCIO RÁPIDO ==================== -->
    <div id="modalSocioRapido" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="text-lg font-black text-slate-800">Registrar Nuevo Socio</h3>
                <button type="button" onclick="document.getElementById('modalSocioRapido').classList.add('hidden')"
                        class="text-slate-400 hover:text-slate-600 font-black text-lg cursor-pointer">✕</button>
            </div>

            <form action="{{ route('socios.rapido') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">DNI *</label>
                    <input type="text" name="dni" maxlength="8" required class="w-full rounded-2xl border-slate-200 text-xs font-bold px-4 py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Nombres *</label>
                    <input type="text" name="nombres" required class="w-full rounded-2xl border-slate-200 text-xs font-bold px-4 py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Apellidos *</label>
                    <input type="text" name="apellidos" required class="w-full rounded-2xl border-slate-200 text-xs font-bold px-4 py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1">Teléfono</label>
                    <input type="text" name="telefono" class="w-full rounded-2xl border-slate-200 text-xs font-bold px-4 py-2.5">
                </div>
                <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('modalSocioRapido').classList.add('hidden')"
                            class="px-4 py-2.5 rounded-2xl bg-slate-200 text-slate-700 font-extrabold text-xs cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-2xl bg-indigo-600 text-white font-extrabold text-xs shadow-md cursor-pointer">
                        Guardar Socio
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        input[name="plan_id"]:checked + span + div .check-circulo,
        input[name="plan_id"]:checked + div .check-circulo {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: #ffffff;
        }
    </style>

    <script>
        let totalPlanActual = {{ (float)($planes->first()->precio ?? 0) }};
        let diasPlanActual = {{ (int)($planes->first()->duracion_dias ?? 30) }};

        function actualizarFechaVencimientoVisual() {
            const inputInicio = document.querySelector('input[name="fecha_inicio"]');
            const badge = document.getElementById('textoVencimientoPlan');
            if (!inputInicio || !badge || !inputInicio.value) return;

            const partes = inputInicio.value.split('-');
            const fecha = new Date(partes[0], partes[1] - 1, partes[2]);
            fecha.setDate(fecha.getDate() + diasPlanActual);

            const dd = String(fecha.getDate()).padStart(2, '0');
            const mm = String(fecha.getMonth() + 1).padStart(2, '0');
            const yyyy = fecha.getFullYear();
            badge.innerText = `📅 Vencimiento estimado: ${dd}/${mm}/${yyyy}`;
        }

        document.querySelector('input[name="fecha_inicio"]')?.addEventListener('change', actualizarFechaVencimientoVisual);

        function actualizarTotalPlan(precio, dias = 30) {
            totalPlanActual = parseFloat(precio) || 0;
            diasPlanActual = parseInt(dias) || 30;

            document.getElementById('montoTotalMostrar').innerText = 'S/ ' + totalPlanActual.toFixed(2);
            actualizarFechaVencimientoVisual();

            if (document.querySelector('input[name="medio_pago"]:checked')?.value === 'mixto') {
                const mitad = (totalPlanActual / 2).toFixed(2);
                document.getElementById('memMontoEf').value = mitad;
                document.getElementById('memMontoSeg').value = (totalPlanActual - parseFloat(mitad)).toFixed(2);
                validarCuadreMembresia();
            }
        }

        function toggleMixtoMembresia() {
            const medio = document.querySelector('input[name="medio_pago"]:checked')?.value;
            const panel = document.getElementById('panelMixtoMembresia');
            if (medio === 'mixto') {
                panel.classList.remove('hidden');
                const mitad = (totalPlanActual / 2).toFixed(2);
                document.getElementById('memMontoEf').value = mitad;
                document.getElementById('memMontoSeg').value = (totalPlanActual - parseFloat(mitad)).toFixed(2);
                validarCuadreMembresia();
            } else {
                panel.classList.add('hidden');
            }
        }

        function recalcularMixtoMembresia(origen) {
            const inEf = document.getElementById('memMontoEf');
            const inSeg = document.getElementById('memMontoSeg');

            if (origen === 'ef') {
                const ef = Math.min(totalPlanActual, Math.max(0, parseFloat(inEf.value) || 0));
                inSeg.value = (totalPlanActual - ef).toFixed(2);
            } else {
                const seg = Math.min(totalPlanActual, Math.max(0, parseFloat(inSeg.value) || 0));
                inEf.value = (totalPlanActual - seg).toFixed(2);
            }
            validarCuadreMembresia();
        }

        function validarCuadreMembresia() {
            const ef = parseFloat(document.getElementById('memMontoEf').value) || 0;
            const seg = parseFloat(document.getElementById('memMontoSeg').value) || 0;
            const tipoSeg = document.getElementById('memSegundoMedio').value === 'tarjeta' ? 'Tarjeta' : 'Yape/Plin';
            const msg = document.getElementById('msgCuadreMembresia');
            const diff = Math.abs((ef + seg) - totalPlanActual);

            if (diff <= 0.05 && ef > 0 && seg > 0) {
                msg.className = 'text-[11px] font-extrabold text-emerald-600';
                msg.innerText = `✔ Efectivo: S/ ${ef.toFixed(2)} + ${tipoSeg}: S/ ${seg.toFixed(2)}`;
            } else {
                msg.className = 'text-[11px] font-extrabold text-rose-600';
                msg.innerText = `⚠ La suma (S/ ${(ef + seg).toFixed(2)}) debe ser igual a S/ ${totalPlanActual.toFixed(2)}`;
            }
        }

        function actualizarMontoPaseModal() {
            if (document.getElementById('selectMedioPaseModal').value === 'mixto') {
                const total = parseFloat(document.getElementById('modalTarifaPase').value) || 0;
                const mitad = (total / 2).toFixed(2);
                document.getElementById('modalPaseEf').value = mitad;
                document.getElementById('modalPaseSeg').value = (total - parseFloat(mitad)).toFixed(2);
            }
        }

        function toggleMixtoPaseModal() {
            const sel = document.getElementById('selectMedioPaseModal');
            const panel = document.getElementById('panelMixtoPaseModal');
            if (sel.value === 'mixto') {
                panel.classList.remove('hidden');
                actualizarMontoPaseModal();
            } else {
                panel.classList.add('hidden');
            }
        }

        function recalcularMixtoPaseModal(origen) {
            const total = parseFloat(document.getElementById('modalTarifaPase').value) || 0;
            const inEf = document.getElementById('modalPaseEf');
            const inSeg = document.getElementById('modalPaseSeg');

            if (origen === 'ef') {
                const ef = Math.min(total, Math.max(0, parseFloat(inEf.value) || 0));
                inSeg.value = (total - ef).toFixed(2);
            } else {
                const seg = Math.min(total, Math.max(0, parseFloat(inSeg.value) || 0));
                inEf.value = (total - seg).toFixed(2);
            }
        }
    </script>
</x-app-layout>