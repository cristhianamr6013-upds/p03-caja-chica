<?php

namespace App\Services;

use App\Models\Caja;
use App\Models\Movimiento;
use Illuminate\Support\Facades\DB;
use Exception;

class MovimientoService
{
    /**
     * H2: Registrar asignación de dinero (reposición) a un fondo.
     */
    public function registrarAsignacion(array $data): Movimiento
    {
        return DB::transaction(function () use ($data) {
            // Bloqueo pesimista (FOR UPDATE) sobre la caja
            $caja = Caja::where('id', $data['caja_id'])->lockForUpdate()->firstOrFail();

            if ($caja->estado !== 'abierta') {
                throw new Exception('No se puede asignar dinero a un fondo cerrado.');
            }

            if ($data['monto'] <= 0) {
                throw new Exception('El monto de la asignación debe ser mayor a 0.');
            }

            return Movimiento::create([
                'caja_id'      => $caja->id,
                'categoria_id' => null, // Las asignaciones/reposiciones no requieren categoría de gasto
                'tipo'         => 'reposicion',
                'monto'        => $data['monto'],
                'concepto'     => trim($data['concepto']),
                'comprobante'  => $data['comprobante'] ?? null,
                'user_id'      => $data['user_id'] ?? 1,
            ]);
        });
    }
}