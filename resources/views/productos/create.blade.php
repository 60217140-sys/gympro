<x-app-layout>
    <div class="max-w-2xl mx-auto py-8 px-4">
        <div class="bg-white rounded-3xl p-8 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-5 mb-6">
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">
                        Inventario GymPro
                    </span>
                    <h2 class="text-2xl font-black text-slate-800 mt-2">Registrar Nuevo Producto</h2>
                </div>
                <a href="{{ route('productos.index') }}" class="text-xs font-bold text-slate-400 hover:text-slate-600">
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

            <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Fila 1: Código Automático y Categoría -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Código de Producto (Automático)
                        </label>
                        <div class="relative">
                            <input type="text" name="codigo" value="{{ $codigoAutomatico }}" readonly
                                   class="w-full rounded-2xl border-slate-200 bg-slate-100 text-slate-600 font-mono font-extrabold text-sm px-4 py-2.5 cursor-not-allowed">
                            <span class="absolute right-3 top-2.5 text-xs text-slate-400 font-bold">🔒 Auto</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Categoría
                        </label>
                        <select name="categoria"
                                class="w-full rounded-2xl border-slate-300 bg-slate-50 text-slate-800 font-bold text-sm px-4 py-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="Bebidas">🥤 Bebidas</option>
                            <option value="Suplementos">💪 Suplementos</option>
                            <option value="Snacks">🍫 Snacks</option>
                            <option value="Accesorios">🧤 Accesorios</option>
                        </select>
                    </div>
                </div>

                <!-- Nombre del Producto -->
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                        Nombre del Producto *
                    </label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" required
                           placeholder="Ej: Agua Mineral San Mateo 600ml"
                           class="w-full rounded-2xl border-slate-300 bg-slate-50 text-slate-800 font-semibold text-sm px-4 py-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Fila 2: Precio, Stock Inicial, Stock Mínimo -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Precio (S/) *
                        </label>
                        <input type="number" step="0.10" min="0.10" name="precio" value="{{ old('precio') }}" required
                               placeholder="0.00"
                               class="w-full rounded-2xl border-slate-300 bg-slate-50 text-slate-800 font-extrabold text-sm px-4 py-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Stock Inicial *
                        </label>
                        <input type="number" min="0" name="stock" value="{{ old('stock', 10) }}" required
                               class="w-full rounded-2xl border-slate-300 bg-slate-50 text-slate-800 font-extrabold text-sm px-4 py-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                            Stock Mínimo
                        </label>
                        <input type="number" min="1" name="stock_minimo" value="{{ old('stock_minimo', 5) }}"
                               class="w-full rounded-2xl border-slate-300 bg-slate-50 text-slate-800 font-extrabold text-sm px-4 py-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <!-- Subida de Imagen Propia con Vista Previa -->
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                        Imagen del Producto (Subir desde tu equipo)
                    </label>
                    <div class="flex items-center gap-4 p-4 rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50/70">
                        <div class="w-20 h-20 rounded-2xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                            <img id="previewImg" src="" alt="Vista previa" class="hidden w-full h-full object-cover">
                            <span id="previewPlaceholder" class="text-2xl">🖼️</span>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="imagen" id="inputImagen" accept="image/*"
                                   onchange="mostrarVistaPrevia(event)"
                                   class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer">
                            <p class="text-[11px] text-slate-400 font-semibold mt-1.5">
                                Formatos JPG, PNG o WEBP (Máx. 3 MB).
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                    <a href="{{ route('productos.index') }}"
                       class="px-5 py-2.5 rounded-2xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-all">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs shadow-md transition-all cursor-pointer">
                        💾 Guardar Producto
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function mostrarVistaPrevia(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('previewImg');
                const placeholder = document.getElementById('previewPlaceholder');
                img.src = e.target.result;
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    </script>
</x-app-layout>