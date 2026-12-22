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
     * H5: Configurar el monto mínimo permitido para un fondo (permite NULL = sin umbral).
     */
    public function configurarMontoMinimo(int $cajaId, ?float $montoMinimo): Caja
    {
        return DB::transaction(function () use ($cajaId, $montoMinimo) {
            if (!is_null($montoMinimo) && $montoMinimo < 0) {
                throw new Exception('El monto mínimo no puede ser negativo.');
            }

            $caja = Caja::where('id', $cajaId)->lockForUpdate()->firstOrFail();
            $caja->monto_minimo = $montoMinimo;
            $caja->save();

            return $caja;
        });
    }

    /**
     * H6 y H7: Consultar fondos en alerta estricta (saldo_actual < monto_minimo)
     * ordenados por brecha descendente (mayor urgencia primero).
     */
    public function obtenerAlertasConBrecha(): Collection
    {
        return DB::table('v_alertas_caja')
            ->orderBy('brecha', 'desc')
            ->orderBy('nombre', 'asc')
            ->get();
    }
    /**
     * H8: Resumen ejecutivo de fondos a reponer hoy.
     */
    public function obtenerResumenReposicion(): array
    {
        $alertas = $this->obtenerAlertasConBrecha();

        return [
            'cantidad_fondos' => $alertas->count(),
            'total_reponer'   => (float) $alertas->sum('brecha'),
            'mayor_brecha'    => $alertas->first(),
        ];
    }
}