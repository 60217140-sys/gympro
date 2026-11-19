<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Caja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::orderBy('nombre')->get();
        $agotadosCount = $productos->where('stock', '<=', 0)->count();

        return view('productos.index', compact('productos', 'agotadosCount'));
    }

    public function create()
    {
        $codigoAutomatico = $this->generarSiguienteCodigo();
        return view('productos.create', compact('codigoAutomatico'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'categoria' => 'nullable|string|max:100',
            'precio' => 'required|numeric|min:0.1',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'nullable|integer|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $codigo = $request->filled('codigo') ? trim($request->codigo) : $this->generarSiguienteCodigo();

        if (Producto::where('codigo', $codigo)->exists()) {
            $codigo = $this->generarSiguienteCodigo();
        }

        $rutaImagen = null;
        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('productos', 'public');
            $rutaImagen = '/storage/' . $path;
        }

        $columnas = Schema::getColumnListing('productos');
        $datos = [
            'codigo' => $codigo,
            'nombre' => trim($request->nombre),
            'precio' => $request->precio,
            'stock' => $request->stock,
        ];

        if (in_array('categoria', $columnas)) {
            $datos['categoria'] = $request->categoria ?? 'General';
        }
        if (in_array('stock_minimo', $columnas)) {
            $datos['stock_minimo'] = $request->stock_minimo ?? 5;
        }
        if ($rutaImagen) {
            if (in_array('imagen', $columnas)) $datos['imagen'] = $rutaImagen;
            if (in_array('imagen_url', $columnas)) $datos['imagen_url'] = $rutaImagen;
            if (in_array('foto', $columnas)) $datos['foto'] = $rutaImagen;
        }

        Producto::create($datos);

        return redirect()->route('productos.index')
            ->with('success', "Producto {$request->nombre} ({$codigo}) registrado exitosamente.");
    }

    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'categoria' => 'nullable|string|max:100',
            'precio' => 'required|numeric|min:0.1',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'nullable|integer|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $columnas = Schema::getColumnListing('productos');
        $datos = [
            'nombre' => trim($request->nombre),
            'precio' => $request->precio,
            'stock' => $request->stock,
        ];

        if (in_array('categoria', $columnas) && $request->filled('categoria')) {
            $datos['categoria'] = $request->categoria;
        }
        if (in_array('stock_minimo', $columnas) && $request->filled('stock_minimo')) {
            $datos['stock_minimo'] = $request->stock_minimo;
        }

        if ($request->hasFile('imagen')) {
            $imgAnterior = $producto->imagen ?? $producto->imagen_url ?? $producto->foto ?? null;
            if ($imgAnterior && str_starts_with($imgAnterior, '/storage/')) {
                $rutaRelativa = str_replace('/storage/', '', $imgAnterior);
                Storage::disk('public')->delete($rutaRelativa);
            }

            $path = $request->file('imagen')->store('productos', 'public');
            $rutaImagen = '/storage/' . $path;

            if (in_array('imagen', $columnas)) $datos['imagen'] = $rutaImagen;
            if (in_array('imagen_url', $columnas)) $datos['imagen_url'] = $rutaImagen;
            if (in_array('foto', $columnas)) $datos['foto'] = $rutaImagen;
        }

        $producto->update($datos);

        return redirect()->route('productos.index', ['vista' => 'inventario'])
            ->with('success', "Producto {$producto->nombre} ({$producto->codigo}) actualizado correctamente.");
    }

    public function agregarStock(Request $request, Producto $producto)
    {
        $request->validate([
            'cantidad' => 'required|integer|min:1|max:5000',
        ]);

        $producto->increment('stock', (int) $request->cantidad);

        return redirect()->route('productos.index', ['vista' => 'agotados'])
            ->with('success', "Se agregaron +{$request->cantidad} unidades a {$producto->nombre}. Stock actual: {$producto->fresh()->stock}.");
    }

    public function destroy(Producto $producto)
    {
        try {
            $imgActual = $producto->imagen ?? $producto->imagen_url ?? $producto->foto ?? null;
            $nombre = $producto->nombre;

            $producto->delete();

            if ($imgActual && str_starts_with($imgActual, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $imgActual));
            }

            return redirect()->route('productos.index', ['vista' => 'inventario'])
                ->with('success', "Producto {$nombre} eliminado del inventario.");
        } catch (\Exception $e) {
            $producto->update(['stock' => 0]);
            return redirect()->route('productos.index', ['vista' => 'agotados'])
                ->with('success', "El producto ya tiene boletas registradas, por lo que su stock se puso en 0 para retirarlo del POS sin dañar tu historial.");
        }
    }

    public function vender(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:productos,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'medio_pago' => 'required|string',
            'cliente_nombre' => 'nullable|string|max:150',
            'cliente_dni' => 'nullable|string|max:15',
        ]);

        $caja = Caja::where('estado', 'abierta')->latest()->first();
        if (!$caja) {
            return response()->json(['error' => 'La caja debe estar ABIERTA para registrar ventas.'], 422);
        }

        return DB::transaction(function () use ($request, $caja) {
            $totalVenta = 0;
            $lineas = [];

            foreach ($request->items as $item) {
                $producto = Producto::lockForUpdate()->findOrFail($item['id']);
                if ($producto->stock < $item['cantidad']) {
                    throw new \Exception("Stock insuficiente para {$producto->nombre} (Disponible: {$producto->stock}).");
                }

                $subtotal = $producto->precio * $item['cantidad'];
                $totalVenta += $subtotal;
                $producto->decrement('stock', $item['cantidad']);

                $lineas[] = [
                    'producto' => $producto,
                    'cantidad' => $item['cantidad'],
                    'precio' => $producto->precio,
                    'subtotal' => $subtotal,
                ];
            }

            $columnasVentas = Schema::getColumnListing('ventas');
            $ultimoId = (DB::table('ventas')->max('id') ?? 0) + 1;
            $folio = 'B001-' . str_pad($ultimoId, 6, '0', STR_PAD_LEFT);

            $datosVenta = [
                'total' => $totalVenta,
                'medio_pago' => $request->medio_pago,
                'user_id' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (in_array('cliente_nombre', $columnasVentas)) $datosVenta['cliente_nombre'] = $request->cliente_nombre ?: 'Cliente POS';
            if (in_array('cliente_dni', $columnasVentas)) $datosVenta['cliente_dni'] = $request->cliente_dni ?: '00000000';
            if (in_array('numero_boleta', $columnasVentas)) $datosVenta['numero_boleta'] = $folio;

            $ventaId = DB::table('ventas')->insertGetId($datosVenta);

            foreach (['detalle_ventas', 'venta_detalles'] as $tablaDet) {
                if (Schema::hasTable($tablaDet)) {
                    $colsDet = Schema::getColumnListing($tablaDet);
                    foreach ($lineas as $l) {
                        $det = [
                            'venta_id' => $ventaId,
                            'producto_id' => $l['producto']->id,
                            'cantidad' => $l['cantidad'],
                            'precio_unitario' => $l['precio'],
                            'subtotal' => $l['subtotal'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                        if (in_array('descripcion', $colsDet)) $det['descripcion'] = $l['producto']->nombre;
                        DB::table($tablaDet)->insert($det);
                    }
                    break;
                }
            }

            $caja->increment('total_sistema', $totalVenta);

            return response()->json([
                'success' => true,
                'venta_id' => $ventaId,
                'boleta_url' => route('productos.boleta', $ventaId),
            ]);
        });
    }

    public function boleta($ventaId)
    {
        $venta = \App\Models\Venta::with(['detalles.producto', 'usuario'])->findOrFail($ventaId);
        return view('productos.boleta', compact('venta'));
    }

    private function generarSiguienteCodigo(): string
    {
        $maxId = (Producto::max('id') ?? 0) + 1;
        $codigo = 'PROD-' . str_pad($maxId, 3, '0', STR_PAD_LEFT);

        while (Producto::where('codigo', $codigo)->exists()) {
            $maxId++;
            $codigo = 'PROD-' . str_pad($maxId, 3, '0', STR_PAD_LEFT);
        }

        return $codigo;
    }
}