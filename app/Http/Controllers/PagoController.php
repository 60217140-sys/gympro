<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function comprobante(Pago $pago)
    {
        $pago->load(['membresia.socio', 'membresia.plan', 'usuario']);
        return view('pagos.comprobante', compact('pago'));
    }

    public function anular(Request $request, Pago $pago)
    {
        $request->validate([
            'motivo_anulacion' => 'required|string|max:255',
        ]);

        $pago->update([
            'estado' => 'anulado',
            'motivo_anulacion' => $request->motivo_anulacion,
        ]);

        return back()->with('success', 'El pago ha sido anulado correctamente.');
    }
}