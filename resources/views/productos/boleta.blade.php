<x-app-layout>
    @php
        $total = (float) ($venta->total ?? 0);
        $opGravada = $total / 1.18;
        $igv = $total - $opGravada;
        $medioRaw = $venta->medio_pago ?? 'EFECTIVO';
        $esMixto = str_contains(strtolower($medioRaw), 'mixto');

        $desgloseMixto = [];
        if ($esMixto) {
            preg_match('/efectivo:\s*s\/\s*([0-9.]+)/i', $medioRaw, $mEf);
            preg_match('/tarjeta:\s*s\/\s*([0-9.]+)/i', $medioRaw, $mTarj);
            preg_match('/yape\/plin:\s*s\/\s*([0-9.]+)/i', $medioRaw, $mYape);

            if (!empty($mEf[1])) $desgloseMixto[] = ['label' => 'Efectivo', 'monto' => (float)$mEf[1]];
            if (!empty($mTarj[1])) $desgloseMixto[] = ['label' => 'Tarjeta', 'monto' => (float)$mTarj[1]];
            if (!empty($mYape[1])) $desgloseMixto[] = ['label' => 'Yape / Plin', 'monto' => (float)$mYape[1]];
        }
    @endphp

    <div class="max-w-md mx-auto py-8 px-4">
        @if (session('success'))
            <div class="mb-5 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-2xl shadow-sm font-bold text-xs">
                {{ session('success') }}
            </div>
        @endif

        <div id="areaBoleta" class="bg-white rounded-3xl p-8 shadow-xl border border-slate-200 text-slate-800">
            <!-- Cabecera Gimnasio -->
            <div class="text-center border-b border-dashed border-slate-300 pb-5">
                <h1 class="text-3xl font-black text-indigo-600 tracking-tight">GymPro</h1>
                <p class="text-[11px] font-extrabold text-slate-600 uppercase tracking-wider mt-1">
                    GIMNASIO & CENTRO DE ENTRENAMIENTO
                </p>
                <p class="text-[11px] font-semibold text-slate-400 mt-0.5">RUC: 20600000001</p>

                <div class="mt-4 bg-slate-100 rounded-2xl py-3 px-4">
                    <p class="text-sm font-black text-slate-900 uppercase">BOLETA DE VENTA ELECTRÓNICA</p>
                    <p class="text-xs font-mono font-extrabold text-slate-600 mt-0.5">
                        N° {{ $venta->numero_boleta ?? ('B001-' . str_pad($venta->id, 6, '0', STR_PAD_LEFT)) }}
                    </p>
                </div>
            </div>

            <!-- Datos del Cliente y Pago -->
            <div class="py-4 border-b border-dashed border-slate-300 space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="font-bold text-slate-400">FECHA:</span>
                    <span class="font-extrabold text-slate-800">{{ \Carbon\Carbon::parse($venta->created_at)->format('d/m/Y H:i A') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-bold text-slate-400">CLIENTE:</span>
                    <span class="font-extrabold text-slate-800 text-right">{{ $venta->cliente_nombre ?? 'Cliente General' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-bold text-slate-400">DNI/CE:</span>
                    <span class="font-extrabold text-slate-800">{{ $venta->cliente_dni ?? '00000000' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-bold text-slate-400">CAJERO:</span>
                    <span class="font-extrabold text-slate-800">{{ $venta->usuario->name ?? 'Recepcionista' }}</span>
                </div>
                <div class="flex justify-between items-start">
                    <span class="font-bold text-slate-400">MEDIO PAGO:</span>
                    <span class="font-black text-indigo-600 uppercase text-right">
                        {{ $esMixto ? 'PAGO MIXTO' : str_replace('_', '/', $medioRaw) }}
                    </span>
                </div>

                @if($esMixto && count($desgloseMixto) > 0)
                    <div class="mt-2 bg-indigo-50/80 rounded-xl p-2.5 space-y-1 border border-indigo-100">
                        @foreach($desgloseMixto as $parte)
                            <div class="flex justify-between text-[11px]">
                                <span class="font-bold text-indigo-700">• {{ $parte['label'] }}:</span>
                                <span class="font-black text-indigo-900">S/ {{ number_format($parte['monto'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Detalle de Ítems -->
            <div class="py-4 border-b border-dashed border-slate-300">
                <div class="flex justify-between text-[10px] font-extrabold uppercase text-slate-400 pb-2 border-b border-slate-100">
                    <span>CANT / CONCEPTO</span>
                    <span>TOTAL</span>
                </div>

                <div class="divide-y divide-slate-100 mt-2 space-y-2">
                    @forelse($venta->detalles as $det)
                        <div class="pt-2 flex justify-between items-start text-xs">
                            <div>
                                <p class="font-extrabold text-slate-800">
                                    {{ $det->descripcion ?? ($det->producto->nombre ?? 'Concepto') }}
                                </p>
                                <p class="text-[11px] font-semibold text-slate-400">
                                    {{ $det->cantidad }} x S/ {{ number_format($det->precio_unitario, 2) }}
                                </p>
                            </div>
                            <span class="font-black text-slate-900">S/ {{ number_format($det->subtotal, 2) }}</span>
                        </div>
                    @empty
                        <div class="pt-2 flex justify-between items-start text-xs">
                            <div>
                                <p class="font-extrabold text-slate-800">{{ $venta->cliente_nombre ?? 'Venta General' }}</p>
                                <p class="text-[11px] font-semibold text-slate-400">1 x S/ {{ number_format($total, 2) }}</p>
                            </div>
                            <span class="font-black text-slate-900">S/ {{ number_format($total, 2) }}</span>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Totales e IGV -->
            <div class="pt-4 space-y-1.5 text-xs">
                <div class="flex justify-between text-slate-500 font-bold">
                    <span>OP. GRAVADA:</span>
                    <span>S/ {{ number_format($opGravada, 2) }}</span>
                </div>
                <div class="flex justify-between text-slate-500 font-bold">
                    <span>IGV (18%):</span>
                    <span>S/ {{ number_format($igv, 2) }}</span>
                </div>
                <div class="flex justify-between items-center pt-3 border-t border-slate-200 mt-2">
                    <span class="text-base font-black text-slate-900">TOTAL COMPRA:</span>
                    <span class="text-2xl font-black text-indigo-600">S/ {{ number_format($total, 2) }}</span>
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="mt-7 grid grid-cols-3 gap-2 print:hidden">
                <a href="{{ route('caja.index') }}"
                   class="py-2.5 px-3 rounded-2xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-extrabold text-xs text-center transition-all">
                    📊 Ver en Caja
                </a>
                <a href="{{ route('productos.index') }}"
                   class="py-2.5 px-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-xs text-center transition-all">
                    ← Volver POS
                </a>
                <button type="button" onclick="window.print()"
                        class="py-2.5 px-3 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs text-center shadow-md transition-all cursor-pointer">
                    🖨️ Imprimir
                </button>
            </div>
        </div>
    </div>
</x-app-layout>