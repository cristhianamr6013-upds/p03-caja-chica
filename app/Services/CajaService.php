<?php

namespace App\Services;

use App\Models\Caja;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Exception;

class CajaService
{
    /**
     * H1: Registrar un nuevo fondo de caja chica con nombre único.
     */
    public function registrarFondo(array $data): Caja
    {
        return DB::transaction(function () use ($data) {
            $existe = Caja::whereRaw('LOWER(nombre) = ?', [strtolower(trim($data['nombre']))])->exists();

            if ($existe) {
                throw new Exception('Ya existe un fondo registrado con ese nombre.');
            }

            return Caja::create([
                'nombre'        => trim($data['nombre']),
                'monto_inicial' => $data['monto_inicial'] ?? 0,
                'estado'        => 'abierta',
                'user_id'       => $data['user_id'] ?? 1,
            ]);
        });
    }

    /**
     * H4: Consultar saldo derivado de todos los fondos desde la vista SQL v_saldo_caja.
     */
    public function obtenerSaldosDerivados(): Collection
    {
        return DB::table('v_saldo_caja')
            ->orderBy('caja_id', 'desc')
            ->get();
    }
    /**
     * H5: Configurar el monto mínimo permitido para un fondo.
     */
    public function configurarMontoMinimo(int $cajaId, float $montoMinimo): Caja
    {
        return DB::transaction(function () use ($cajaId, $montoMinimo) {
            if ($montoMinimo < 0) {
                throw new Exception('El monto mínimo no puede ser negativo.');
            }

            $caja = Caja::where('id', $cajaId)->lockForUpdate()->firstOrFail();
            $caja->monto_minimo = $montoMinimo;
            $caja->save();

            return $caja;
        });
    }
    /**
     * H6: Consultar fondos en alerta estricta (saldo_actual < monto_minimo) con su brecha.
     */
    public function obtenerAlertasConBrecha(): Collection
    {
        return DB::table('v_alertas_caja')->get();
    }
}