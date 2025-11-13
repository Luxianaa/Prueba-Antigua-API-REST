<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        return response()->json(Factura::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'empresa' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
            'estado' => 'required|in:pendiente,pagada,cancelada',
            'ci' => 'nullable|string|max:20',
            'referencia_pago' => 'nullable|string|max:100'
        ]);

        $factura = Factura::create($validated);
        return response()->json($factura, 201);
    }

    public function show(Factura $factura)
    {
        return response()->json($factura);
    }

    public function update(Request $request, Factura $factura)
    {
        $validated = $request->validate([
            'empresa' => 'sometimes|string|max:255',
            'monto' => 'sometimes|numeric|min:0',
            'estado' => 'sometimes|in:pendiente,pagada,cancelada',
            'ci' => 'nullable|string|max:20',
            'referencia_pago' => 'nullable|string|max:100'
        ]);

        $factura->update($validated);
        return response()->json($factura);
    }

    public function destroy(Factura $factura)
    {
        $factura->delete();
        return response()->json(null, 204);
    }

    public function pagar(Request $request, $id)
    {
        $factura = Factura::findOrFail($id);

        $validated = $request->validate([
            'referencia_pago' => 'required|string',
            'monto_pagado' => 'required|numeric|min:0'
        ]);

        if ($validated['monto_pagado'] < $factura->monto) {
            return response()->json(['error' => 'Monto insuficiente'], 422);
        }

        $factura->update([
            'estado' => 'pagada',
            'referencia_pago' => $validated['referencia_pago']
        ]);

        return response()->json($factura);
    }
}