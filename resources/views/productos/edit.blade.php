<x-app-layout>
    @php
        $imagenActual = $producto->imagen ?? $producto->imagen_url ?? $producto->foto ?? null;
    @endphp

    <div class="max-w-2xl mx-auto py-8 px-4">
        <div class="bg-white rounded-3xl p-8 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-5 mb-6">
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-amber-600 bg-amber-50 px-3 py-1 rounded-full">
                        Editar Producto • {{ $producto->codigo }}
                    </span>
                    <h2 class="text-2xl font-black text-slate-800 mt-2">Modificar {{ $producto->nombre }}</h2>
                </div>
                <a href="{{ route('productos.index', ['vista' => 'inventario']) }}" class="text-xs font-bold text-slate-400 hover:text-slate-600">
                    ✕ Cerrar
                </a>
            </div>

            @if ($errors->any())
                <div class="mb-5 bg-rose-50 border-l-4 border-rose-500 text-rose-700 p-4 rounded-2xl text-xs font-bold">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('productos.update', $producto) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Código (Solo lectura) y Categoría -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Código de Producto
                        </label>
                        <input type="text" value="{{ $producto->codigo }}" readonly
                               class="w-full rounded-2xl border-slate-200 bg-slate-100 text-slate-500 font-mono font-extrabold text-sm px-4 py-2.5 cursor-not-allowed">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Categoría
                        </label>
                        <select name="categoria"
                                class="w-full rounded-2xl border-slate-300 bg-slate-50 text-slate-800 font-bold text-sm px-4 py-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach(['Bebidas' => '🥤 Bebidas', 'Suplementos' => '💪 Suplementos', 'Snacks' => '🍫 Snacks', 'Accesorios' => '🧤 Accesorios'] as $val => $etiqueta)
                                <option value="{{ $val }}" {{ ($producto->categoria ?? '') === $val ? 'selected' : '' }}>
                                    {{ $etiqueta }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Nombre del Producto -->
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                        Nombre del Producto *
                    </label>
                    <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required
                           class="w-full rounded-2xl border-slate-300 bg-slate-50 text-slate-800 font-semibold text-sm px-4 py-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Precio, Stock y Stock Mínimo -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Precio (S/) *
                        </label>
                        <input type="number" step="0.10" min="0.10" name="precio" value="{{ old('precio', $producto->precio) }}" required
                               class="w-full rounded-2xl border-slate-300 bg-slate-50 text-slate-800 font-extrabold text-sm px-4 py-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Stock Actual *
                        </label>
                        <input type="number" min="0" name="stock" value="{{ old('stock', $producto->stock) }}" required
                               class="w-full rounded-2xl border-slate-300 bg-slate-50 text-slate-800 font-extrabold text-sm px-4 py-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Stock Mínimo
                        </label>
                        <input type="number" min="1" name="stock_minimo" value="{{ old('stock_minimo', $producto->stock_minimo ?? 5) }}"
                               class="w-full rounded-2xl border-slate-300 bg-slate-50 text-slate-800 font-extrabold text-sm px-4 py-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <!-- Cambiar Imagen del Producto -->
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                        Imagen del Producto (Subir nueva para reemplazar)
                    </label>
                    <div class="flex items-center gap-4 p-4 rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50/70">
                        <div class="w-20 h-20 rounded-2xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                            @if($imagenActual)
                                <img id="previewImgEdit" src="{{ $imagenActual }}" alt="{{ $producto->nombre }}"
                                     onerror="this.style.display='none'; document.getElementById('previewPlaceholderEdit').classList.remove('hidden');"
                                     class="w-full h-full object-cover">
                                <span id="previewPlaceholderEdit" class="hidden text-2xl">🖼️</span>
                            @else
                                <img id="previewImgEdit" src="" alt="Vista previa" class="hidden w-full h-full object-cover">
                                <span id="previewPlaceholderEdit" class="text-2xl">🖼️</span>
                            @endif
                        </div>

                        <div class="flex-1">
                            <input type="file" name="imagen" accept="image/*"
                                   onchange="mostrarVistaPreviaEdit(event)"
                                   class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-amber-500 file:text-white hover:file:bg-amber-600 cursor-pointer">
                            <p class="text-[11px] text-slate-400 font-semibold mt-1.5">
                                Si no eliges una imagen nueva, se mantendrá la actual.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Botones Guardar y Cancelar -->
                <div class="pt-4 flex items-center justify-between border-t border-slate-100">
                    <a href="{{ route('productos.index', ['vista' => 'inventario']) }}"
                       class="px-5 py-2.5 rounded-2xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-all">
                        ← Volver
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs shadow-md transition-all cursor-pointer">
                        💾 Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function mostrarVistaPreviaEdit(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('previewImgEdit');
                const placeholder = document.getElementById('previewPlaceholderEdit');
                img.src = e.target.result;
                img.style.display = 'block';
                img.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    </script>
</x-app-layout>