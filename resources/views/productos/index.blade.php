<x-app-layout>
    <div class="space-y-6 max-w-7xl mx-auto pb-12">

        @if (session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-2xl shadow-sm font-bold text-xs">
                {{ session('success') }}
            </div>
        @endif

        <!-- Encabezado y Selector de Vistas -->
        <div class="bg-slate-700/85 backdrop-blur-md rounded-3xl p-6 text-white shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-600/30 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="text-xs bg-indigo-500/30 text-indigo-200 px-3 py-1 rounded-full font-bold">Módulo de Almacén</span>
                <h1 class="text-2xl font-extrabold mt-1">Punto de Venta & Inventario</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" onclick="cambiarVista('pos')" id="btnVistaPos"
                        class="px-4 py-2.5 rounded-2xl text-xs font-extrabold bg-indigo-600 text-white shadow-md transition-all cursor-pointer">
                    🛒 Modo Venta (POS)
                </button>

                <button type="button" onclick="cambiarVista('inventario')" id="btnVistaInventario"
                        class="px-4 py-2.5 rounded-2xl text-xs font-extrabold bg-slate-800/70 text-slate-200 hover:bg-slate-800 transition-all cursor-pointer">
                    📋 Lista de Inventario
                </button>

                <button type="button" onclick="cambiarVista('agotados')" id="btnVistaAgotados"
                        class="px-4 py-2.5 rounded-2xl text-xs font-extrabold bg-rose-600/90 hover:bg-rose-600 text-white shadow-md transition-all flex items-center gap-2 cursor-pointer">
                    📦 Agregar Stock
                    @if($agotadosCount > 0)
                        <span class="bg-white text-rose-600 px-2 py-0.5 rounded-full text-[10px] font-black">
                            {{ $agotadosCount }}
                        </span>
                    @endif
                </button>

                <a href="{{ route('productos.create') }}"
                   class="px-4 py-2.5 rounded-2xl text-xs font-extrabold bg-emerald-500 hover:bg-emerald-600 text-white shadow-md transition-all">
                    + Nuevo Producto
                </a>
            </div>
        </div>

        <!-- ==================== VISTA 1: MODO VENTA (POS) ==================== -->
        <div id="seccionPos" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-5">
                <!-- Buscador y Filtros -->
                <div class="bg-slate-100 rounded-3xl p-4 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex flex-col sm:flex-row gap-3 justify-between">
                    <input type="text" id="buscadorPos" onkeyup="filtrarProductos()"
                           placeholder="🔍 Buscar por nombre o código..."
                           class="w-full sm:w-72 rounded-2xl border-slate-200 bg-white text-xs font-bold text-slate-700 px-4 py-2.5">

                    <div class="flex flex-wrap gap-1.5">
                        @foreach(['Todos', 'Bebidas', 'Suplementos', 'Snacks'] as $cat)
                            <button type="button" onclick="filtrarCategoria('{{ $cat }}', this)"
                                    class="btn-cat px-3.5 py-2 rounded-xl text-xs font-extrabold transition-all cursor-pointer {{ $cat === 'Todos' ? 'bg-indigo-600 text-white' : 'bg-white text-slate-600 hover:bg-slate-200' }}">
                                {{ $cat }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Grid de Productos Disponibles (Solo Stock > 0) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4" id="gridProductosPos">
                    @forelse($productos->where('stock', '>', 0) as $prod)
                        @php
                            $imgUrl = $prod->imagen ?? $prod->imagen_url ?? $prod->foto ?? null;
                            $stockMin = $prod->stock_minimo ?? 5;
                        @endphp
                        <div onclick="agregarAlCarrito({{ $prod->id }}, '{{ addslashes($prod->nombre) }}', {{ $prod->precio }}, {{ $prod->stock }})"
                             data-nombre="{{ strtolower($prod->nombre . ' ' . $prod->codigo) }}"
                             data-categoria="{{ $prod->categoria ?? 'General' }}"
                             class="tarjeta-producto bg-slate-100 hover:bg-white rounded-3xl p-4 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 cursor-pointer transition-all hover:-translate-y-1 flex flex-col justify-between">
                            
                            <div class="relative w-full h-36 rounded-2xl bg-slate-200/80 overflow-hidden flex items-center justify-center mb-3">
                                @if($imgUrl)
                                    <img src="{{ $imgUrl }}" alt="{{ $prod->nombre }}"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                         class="w-full h-full object-cover">
                                    <div style="display:none;" class="w-full h-full items-center justify-center text-4xl bg-indigo-50 text-indigo-400">
                                        🥤
                                    </div>
                                @else
                                    <span class="text-4xl">🥤</span>
                                @endif

                                @if($prod->stock <= $stockMin)
                                    <span class="absolute top-2 right-2 bg-rose-500 text-white text-[10px] font-extrabold px-2.5 py-0.5 rounded-full shadow">
                                        Stock Bajo
                                    </span>
                                @endif
                            </div>

                            <div>
                                <p class="text-[10px] font-mono font-extrabold text-slate-400 uppercase">{{ $prod->codigo }}</p>
                                <h3 class="text-sm font-extrabold text-slate-800 mt-0.5 truncate">{{ $prod->nombre }}</h3>
                                <div class="flex items-center justify-between mt-3 pt-2 border-t border-slate-200/70">
                                    <span class="text-sm font-black text-indigo-600">S/ {{ number_format($prod->precio, 2) }}</span>
                                    <span class="text-xs font-bold text-slate-500">Stock: {{ $prod->stock }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 bg-slate-100 rounded-3xl p-10 text-center text-slate-500 font-bold text-xs">
                            No hay productos con stock disponible. Ve a <button type="button" onclick="cambiarVista('agotados')" class="text-rose-600 underline font-extrabold">Agregar Stock</button> para reponer inventario.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Panel Derecho: Orden de Venta -->
            <div class="bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80 flex flex-col justify-between h-fit sticky top-6">
                <div>
                    <h3 class="text-base font-extrabold text-slate-800 border-b border-slate-200 pb-3 mb-4">
                        🛒 Orden de Venta
                    </h3>

                    <div id="listaCarrito" class="space-y-2.5 min-h-[140px] max-h-72 overflow-y-auto">
                        <p class="text-xs text-slate-400 font-bold text-center py-12">
                            Haz clic en un producto para agregarlo a la orden.
                        </p>
                    </div>
                </div>

                <div class="border-t border-slate-200 pt-4 mt-4 space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-extrabold text-slate-700">Total Pagar:</span>
                        <span id="totalCarrito" class="text-2xl font-black text-indigo-600">S/ 0.00</span>
                    </div>

                    <div>
                        <p class="text-[10px] font-extrabold uppercase text-slate-400 mb-2">MÉTODO DE PAGO</p>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" onclick="seleccionarMedio('efectivo', this)"
                                    class="btn-medio py-2 rounded-xl text-xs font-extrabold bg-indigo-600 text-white cursor-pointer">
                                💵 Efectivo
                            </button>
                            <button type="button" onclick="seleccionarMedio('tarjeta', this)"
                                    class="btn-medio py-2 rounded-xl text-xs font-extrabold bg-white text-slate-600 cursor-pointer">
                                💳 Tarjeta
                            </button>
                            <button type="button" onclick="seleccionarMedio('yape_plin', this)"
                                    class="btn-medio py-2 rounded-xl text-xs font-extrabold bg-white text-slate-600 cursor-pointer">
                                📱 Yape/Plin
                            </button>
                            <button type="button" onclick="seleccionarMedio('mixto', this)"
                                    class="btn-medio py-2 rounded-xl text-xs font-extrabold bg-white text-slate-600 cursor-pointer">
                                🔀 Pago Mixto
                            </button>
                        </div>

                        <!-- Panel Pago Dividido / Mixto -->
                        <div id="panelPagoMixto" class="hidden mt-3 p-3.5 rounded-2xl bg-indigo-50/90 border border-indigo-200 space-y-2.5">
                            <p class="text-[11px] font-extrabold text-indigo-800">Dividir pago en dos medios:</p>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-1">Efectivo (S/)</label>
                                    <input type="number" step="0.10" min="0" id="mixtoEfectivo" oninput="calcularMixto('efectivo')"
                                           placeholder="0.00"
                                           class="w-full rounded-xl border-slate-300 bg-white text-xs font-extrabold text-slate-800 px-3 py-1.5">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-1">2do Medio</label>
                                    <select id="mixtoSegundoMedio" onchange="validarCuadreMixto()"
                                            class="w-full rounded-xl border-slate-300 bg-white text-xs font-extrabold text-slate-800 px-2 py-1.5">
                                        <option value="yape_plin">📱 Yape / Plin</option>
                                        <option value="tarjeta">💳 Tarjeta</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-slate-600 mb-1">Monto 2do Medio (S/)</label>
                                <input type="number" step="0.10" min="0" id="mixtoSegundoMonto" oninput="calcularMixto('segundo')"
                                       placeholder="0.00"
                                       class="w-full rounded-xl border-slate-300 bg-white text-xs font-extrabold text-indigo-700 px-3 py-1.5">
                            </div>

                            <p id="mensajeCuadreMixto" class="text-[11px] font-extrabold text-emerald-600">
                                ✔ Montos cuadrados.
                            </p>
                        </div>
                    </div>

                    <button type="button" onclick="procesarVentaPos()" id="btnCobrarPos" disabled
                            class="w-full py-3 rounded-2xl bg-slate-300 text-slate-500 font-extrabold text-xs transition-all cursor-not-allowed">
                        ✓ Cobrar & Emitir Boleta
                    </button>
                </div>
            </div>
        </div>

        <!-- ==================== VISTA 2: LISTA DE INVENTARIO (DISPONIBLES) ==================== -->
        <div id="seccionInventario" class="hidden bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border border-slate-200/80">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-extrabold text-slate-800">Productos Disponibles en Stock</h3>
                <span class="text-xs font-bold text-slate-500">{{ $productos->where('stock', '>', 0)->count() }} productos activos</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase text-slate-400">
                            <th class="py-3 px-4">Imagen</th>
                            <th class="py-3 px-4">Código</th>
                            <th class="py-3 px-4">Producto</th>
                            <th class="py-3 px-4">Precio</th>
                            <th class="py-3 px-4">Stock Actual</th>
                            <th class="py-3 px-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @foreach($productos->where('stock', '>', 0) as $prod)
                            @php $img = $prod->imagen ?? $prod->imagen_url ?? $prod->foto ?? null; @endphp
                            <tr class="hover:bg-white/60">
                                <td class="py-2.5 px-4">
                                    <div class="w-10 h-10 rounded-xl bg-slate-200 overflow-hidden flex items-center justify-center">
                                        @if($img)
                                            <img src="{{ $img }}" alt="" onerror="this.style.display='none'" class="w-full h-full object-cover">
                                        @else
                                            <span>🥤</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-4 font-mono font-extrabold text-slate-500">{{ $prod->codigo }}</td>
                                <td class="py-3 px-4 font-extrabold text-slate-800">{{ $prod->nombre }}</td>
                                <td class="py-3 px-4 font-extrabold text-indigo-600">S/ {{ number_format($prod->precio, 2) }}</td>
                                <td class="py-3 px-4 font-bold text-slate-700">{{ $prod->stock }} unid.</td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('productos.edit', $prod) }}"
                                           class="px-3 py-1.5 rounded-xl bg-amber-100 text-amber-800 font-extrabold hover:bg-amber-200 transition-all">
                                            ✏️ Modificar
                                        </a>

                                        <form action="{{ route('productos.destroy', $prod) }}" method="POST"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar {{ addslashes($prod->nombre) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-xl bg-rose-100 text-rose-700 font-extrabold hover:bg-rose-200 transition-all cursor-pointer">
                                                🗑️ Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ==================== VISTA 3: AGREGAR STOCK (PRODUCTOS EN CERO / AGOTADOS) ==================== -->
        <div id="seccionAgotados" class="hidden bg-slate-100 rounded-3xl p-6 shadow-[8px_8px_16px_#94a3b8,-8px_-8px_16px_#ffffff] border-2 border-rose-200">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5 pb-4 border-b border-slate-200">
                <div>
                    <span class="text-[10px] font-extrabold uppercase bg-rose-100 text-rose-700 px-3 py-1 rounded-full">
                        Reposición de Almacén
                    </span>
                    <h3 class="text-lg font-black text-slate-800 mt-1">Productos Agotados (Stock en 0) & Reposición</h3>
                    <p class="text-xs text-slate-500">Ingresa la cantidad recibida para volver a habilitar el producto en el Punto de Venta.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase text-slate-400">
                            <th class="py-3 px-4">Código</th>
                            <th class="py-3 px-4">Producto</th>
                            <th class="py-3 px-4">Estado</th>
                            <th class="py-3 px-4">Stock Actual</th>
                            <th class="py-3 px-4 text-right">Agregar Stock</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @forelse($productos->where('stock', '<=', 0) as $agotado)
                            <tr class="bg-rose-50/50 hover:bg-rose-50">
                                <td class="py-3.5 px-4 font-mono font-extrabold text-slate-500">{{ $agotado->codigo }}</td>
                                <td class="py-3.5 px-4 font-extrabold text-slate-800">{{ $agotado->nombre }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 font-extrabold text-[10px]">
                                        AGOTADO (0)
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-black text-rose-600">0 unid.</td>
                                <td class="py-3.5 px-4">
                                    <form action="{{ route('productos.agregarStock', $agotado) }}" method="POST" class="flex items-center justify-end gap-2">
                                        @csrf
                                        <input type="number" name="cantidad" min="1" value="10" required
                                               class="w-20 rounded-xl border-slate-300 bg-white text-center font-extrabold text-xs py-1.5">
                                        <button type="submit"
                                                class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs shadow-sm transition-all cursor-pointer">
                                            + Agregar Stock
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-emerald-600 font-extrabold">
                                    ✅ No hay productos agotados en este momento. Todos los productos tienen stock disponible.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        let carrito = [];
        let medioPagoSeleccionado = 'efectivo';

        function cambiarVista(vista) {
            document.getElementById('seccionPos').classList.add('hidden');
            document.getElementById('seccionInventario').classList.add('hidden');
            document.getElementById('seccionAgotados').classList.add('hidden');

            if (vista === 'pos') document.getElementById('seccionPos').classList.remove('hidden');
            if (vista === 'inventario') document.getElementById('seccionInventario').classList.remove('hidden');
            if (vista === 'agotados') document.getElementById('seccionAgotados').classList.remove('hidden');
        }

        const vistaUrl = new URLSearchParams(window.location.search).get('vista');
        if (vistaUrl === 'agotados') cambiarVista('agotados');
        if (vistaUrl === 'inventario') cambiarVista('inventario');

        function filtrarProductos() {
            const q = document.getElementById('buscadorPos').value.toLowerCase();
            document.querySelectorAll('.tarjeta-producto').forEach(card => {
                card.style.display = card.dataset.nombre.includes(q) ? 'flex' : 'none';
            });
        }

        function filtrarCategoria(cat, btn) {
            document.querySelectorAll('.btn-cat').forEach(b => {
                b.classList.remove('bg-indigo-600', 'text-white');
                b.classList.add('bg-white', 'text-slate-600');
            });
            btn.classList.remove('bg-white', 'text-slate-600');
            btn.classList.add('bg-indigo-600', 'text-white');

            document.querySelectorAll('.tarjeta-producto').forEach(card => {
                card.style.display = (cat === 'Todos' || card.dataset.categoria === cat) ? 'flex' : 'none';
            });
        }

        function getTotalActualCarrito() {
            return carrito.reduce((acc, item) => acc + (item.precio * item.cantidad), 0);
        }

        function agregarAlCarrito(id, nombre, precio, stockMax) {
            const existente = carrito.find(i => i.id === id);
            if (existente) {
                if (existente.cantidad < stockMax) {
                    existente.cantidad++;
                } else {
                    alert('Stock máximo alcanzado para ' + nombre);
                }
            } else {
                carrito.push({ id, nombre, precio, cantidad: 1, stockMax });
            }
            renderCarrito();
        }

        function quitarDelCarrito(id) {
            carrito = carrito.filter(i => i.id !== id);
            renderCarrito();
        }

        function renderCarrito() {
            const cont = document.getElementById('listaCarrito');
            const btn = document.getElementById('btnCobrarPos');

            if (carrito.length === 0) {
                cont.innerHTML = '<p class="text-xs text-slate-400 font-bold text-center py-12">Haz clic en un producto para agregarlo a la orden.</p>';
                document.getElementById('totalCarrito').innerText = 'S/ 0.00';
                btn.disabled = true;
                btn.className = 'w-full py-3 rounded-2xl bg-slate-300 text-slate-500 font-extrabold text-xs transition-all cursor-not-allowed';
                return;
            }

            let total = 0;
            cont.innerHTML = carrito.map(item => {
                const sub = item.precio * item.cantidad;
                total += sub;
                return `
                    <div class="bg-white p-3 rounded-2xl flex items-center justify-between text-xs shadow-sm">
                        <div>
                            <p class="font-extrabold text-slate-800">${item.nombre}</p>
                            <p class="text-[11px] text-slate-400 font-bold">${item.cantidad} x S/ ${item.precio.toFixed(2)}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-black text-indigo-600">S/ ${sub.toFixed(2)}</span>
                            <button type="button" onclick="quitarDelCarrito(${item.id})" class="text-rose-500 font-black px-1.5 cursor-pointer">✕</button>
                        </div>
                    </div>
                `;
            }).join('');

            document.getElementById('totalCarrito').innerText = 'S/ ' + total.toFixed(2);
            btn.disabled = false;
            btn.className = 'w-full py-3 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs shadow-md transition-all cursor-pointer';

            if (medioPagoSeleccionado === 'mixto') {
                const mitad = (total / 2).toFixed(2);
                document.getElementById('mixtoEfectivo').value = mitad;
                document.getElementById('mixtoSegundoMonto').value = (total - parseFloat(mitad)).toFixed(2);
                validarCuadreMixto();
            }
        }

        function seleccionarMedio(medio, btn) {
            medioPagoSeleccionado = medio;
            document.querySelectorAll('.btn-medio').forEach(b => {
                b.classList.remove('bg-indigo-600', 'text-white');
                b.classList.add('bg-white', 'text-slate-600');
            });
            btn.classList.remove('bg-white', 'text-slate-600');
            btn.classList.add('bg-indigo-600', 'text-white');

            const panelMixto = document.getElementById('panelPagoMixto');
            if (medio === 'mixto') {
                panelMixto.classList.remove('hidden');
                const total = getTotalActualCarrito();
                const mitad = (total / 2).toFixed(2);
                document.getElementById('mixtoEfectivo').value = mitad;
                document.getElementById('mixtoSegundoMonto').value = (total - parseFloat(mitad)).toFixed(2);
                validarCuadreMixto();
            } else {
                panelMixto.classList.add('hidden');
            }
        }

        function calcularMixto(origen) {
            const total = getTotalActualCarrito();
            const inputEf = document.getElementById('mixtoEfectivo');
            const inputSeg = document.getElementById('mixtoSegundoMonto');

            if (origen === 'efectivo') {
                const ef = Math.min(total, Math.max(0, parseFloat(inputEf.value) || 0));
                inputSeg.value = (total - ef).toFixed(2);
            } else {
                const seg = Math.min(total, Math.max(0, parseFloat(inputSeg.value) || 0));
                inputEf.value = (total - seg).toFixed(2);
            }
            validarCuadreMixto();
        }

        function validarCuadreMixto() {
            const total = getTotalActualCarrito();
            const ef = parseFloat(document.getElementById('mixtoEfectivo').value) || 0;
            const seg = parseFloat(document.getElementById('mixtoSegundoMonto').value) || 0;
            const tipoSeg = document.getElementById('mixtoSegundoMedio').value === 'tarjeta' ? 'Tarjeta' : 'Yape/Plin';
            const msg = document.getElementById('mensajeCuadreMixto');
            const diff = Math.abs((ef + seg) - total);

            if (diff <= 0.05 && ef > 0 && seg > 0) {
                msg.className = 'text-[11px] font-extrabold text-emerald-600';
                msg.innerText = `✔ Efectivo: S/ ${ef.toFixed(2)} + ${tipoSeg}: S/ ${seg.toFixed(2)}`;
                return true;
            } else {
                msg.className = 'text-[11px] font-extrabold text-rose-600';
                msg.innerText = `⚠ La suma (S/ ${(ef + seg).toFixed(2)}) debe ser igual a S/ ${total.toFixed(2)}`;
                return false;
            }
        }

        async function procesarVentaPos() {
            let payloadMedio = medioPagoSeleccionado;

            if (medioPagoSeleccionado === 'mixto') {
                if (!validarCuadreMixto()) {
                    alert('Verifica que ambos montos sumen el Total a Pagar y sean mayores a 0.');
                    return;
                }
                const ef = parseFloat(document.getElementById('mixtoEfectivo').value) || 0;
                const seg = parseFloat(document.getElementById('mixtoSegundoMonto').value) || 0;
                const segTipo = document.getElementById('mixtoSegundoMedio').value === 'tarjeta' ? 'TARJETA' : 'YAPE/PLIN';

                payloadMedio = `MIXTO (EFECTIVO: S/ ${ef.toFixed(2)} | ${segTipo}: S/ ${seg.toFixed(2)})`;
            }

            const btn = document.getElementById('btnCobrarPos');
            btn.disabled = true;
            btn.innerText = 'Procesando...';

            try {
                const res = await fetch("{{ route('productos.vender') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        items: carrito,
                        medio_pago: payloadMedio
                    })
                });

                const data = await res.json();
                if (data.success && data.boleta_url) {
                    window.location.href = data.boleta_url;
                } else {
                    alert(data.error || 'Error al procesar la venta.');
                    btn.disabled = false;
                    btn.innerText = '✓ Cobrar & Emitir Boleta';
                }
            } catch (e) {
                alert('Error de conexión al cobrar.');
                btn.disabled = false;
                btn.innerText = '✓ Cobrar & Emitir Boleta';
            }
        }
    </script>
</x-app-layout>