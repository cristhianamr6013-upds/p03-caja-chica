<?php

namespace App\Http\Controllers;

use App\Services\MovimientoService;
use Illuminate\Http\Request;
use Exception;

class MovimientoController extends Controller
{
    protected MovimientoService $movimientoService;

    public function __construct(MovimientoService $movimientoService)
    {
        $this->movimientoService = $movimientoService;
    }

    public function storeAsignacion(Request $request)
    {
        $validated = $request->validate([
            'caja_id'     => 'required|exists:cajas,id',
            'monto'       => 'required|numeric|gt:0',
            'concepto'    => 'required|string|max:255',
            'comprobante' => 'nullable|string|max:100',
        ], [
            'caja_id.required' => 'Debe seleccionar un fondo.',
            'monto.gt'         => 'El monto debe ser mayor a 0.',
            'concepto.required'=> 'El concepto es obligatorio.',
        ]);

        try {
            $this->movimientoService->registrarAsignacion($validated);
            return redirect()->route('cajas.index')
                ->with('success', 'Asignación de dinero registrada correctamente.');
        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}