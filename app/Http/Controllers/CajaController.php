<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Caja;
use App\Services\CajaService;
use Illuminate\Http\Request;
use Exception;
use App\Models\Movimiento;

class CajaController extends Controller
{
    protected CajaService $cajaService;

    public function __construct(CajaService $cajaService)
    {
        $this->cajaService = $cajaService;
    }

    public function index()
    {
        $cajas = Caja::orderBy('id', 'desc')->get();
        $saldos = $this->cajaService->obtenerSaldosDerivados();
        $categorias = Categoria::orderBy('nombre')->get();
        $movimientos = Movimiento::with(['caja', 'categoria'])->orderBy('id', 'desc')->take(10)->get();

        return view('cajas.index', compact('cajas', 'saldos', 'categorias', 'movimientos'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'        => 'required|string|max:100|unique:cajas,nombre',
            'monto_inicial' => 'nullable|numeric|min:0',
        ], [
            'nombre.required' => 'El nombre del fondo es obligatorio.',
            'nombre.unique'   => 'Ya existe un fondo con ese nombre. Debe ser único.',
            'monto_inicial.min' => 'El monto inicial no puede ser negativo.',
        ]);

        try {
            $this->cajaService->registrarFondo($validated);
            return redirect()->route('cajas.index')
                ->with('success', 'Fondo de caja chica registrado correctamente.');
        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}