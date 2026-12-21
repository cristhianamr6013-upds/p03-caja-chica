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
            $caja = Caja::where('id', $data['caja_id'])->lockForUpdate()->firstOrFail();

            if ($caja->estado !== 'abierta') {
                throw new Exception('No se puede asignar dinero a un fondo cerrado.');
            }

            if ($data['monto'] <= 0) {
                throw new Exception('El monto de la asignación debe ser mayor a 0.');
            }

            return Movimiento::create([
                'caja_id'      => $caja->id,
                'categoria_id' => null,
                'tipo'         => 'reposicion',
                'monto'        => $data['monto'],
                'concepto'     => trim($data['concepto']),
                'comprobante'  => $data['comprobante'] ?? null,
                'user_id'      => $data['user_id'] ?? 1,
            ]);
        });
    }

    /**
     * H3: Registrar gasto (egreso) con regla de rechazo si supera el saldo disponible.
     */
    public function registrarGasto(array $data): Movimiento
    {
        return DB::transaction(function () use ($data) {
            // Bloqueo pesimista (FOR UPDATE) sobre la caja
            $caja = Caja::where('id', $data['caja_id'])->lockForUpdate()->firstOrFail();

            if ($caja->estado !== 'abierta') {
                throw new Exception('No se pueden registrar gastos en un fondo cerrado.');
            }

            if ($data['monto'] <= 0) {
                throw new Exception('El monto del gasto debe ser mayor a 0.');
            }

            // Consultar el saldo derivado actual desde la vista SQL v_saldo_caja
            $vistaSaldo = DB::table('v_saldo_caja')->where('caja_id', $caja->id)->first();
            $saldoActual = $vistaSaldo ? (float) $vistaSaldo->saldo_actual : 0.0;

            // Regla de rechazo: no permitir sobregiro
            if ((float) $data['monto'] > $saldoActual) {
                throw new Exception(
                    'Gasto rechazado: saldo insuficiente. Saldo disponible: Bs. ' . number_format($saldoActual, 2)
                );
            }

            return Movimiento::create([
                'caja_id'      => $caja->id,
                'categoria_id' => $data['categoria_id'],
                'tipo'         => 'egreso',
                'monto'        => $data['monto'],
                'concepto'     => trim($data['concepto']),
                'comprobante'  => $data['comprobante'] ?? null,
                'user_id'      => $data['user_id'] ?? 1,
            ]);
        });
    }
}