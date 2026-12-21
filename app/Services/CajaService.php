<?php

namespace App\Services;

use App\Models\Caja;
use Illuminate\Support\Facades\DB;
use Exception;

class CajaService
{
    /**
     * H1: Registrar un nuevo fondo de caja chica con nombre único.
     */
    public function registrarFondo(array $data): Caja
    {
        return DB::transaction(function () use ($data) {
            // Regla de negocio: verificar que el nombre no esté repetido
            $existe = Caja::whereRaw('LOWER(nombre) = ?', [strtolower(trim($data['nombre']))])->exists();

            if ($existe) {
                throw new Exception('Ya existe un fondo registrado con ese nombre.');
            }

            return Caja::create([
                'nombre'        => trim($data['nombre']),
                'monto_inicial' => $data['monto_inicial'] ?? 0,
                'estado'        => 'abierta',
                'user_id'       => $data['user_id'] ?? 1, // Usuario administrador del seeder
            ]);
        });
    }
}