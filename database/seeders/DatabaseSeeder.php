<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categoria;
use App\Models\Caja;
use App\Models\Movimiento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@cajachica.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('12345678'),
            ]
        );

        $categoriasData = [
            ['nombre' => 'Transporte', 'descripcion' => 'Pasajes y taxis'],
            ['nombre' => 'Material de Oficina', 'descripcion' => 'Hojas, bolígrafos, tinta'],
            ['nombre' => 'Refrigerios', 'descripcion' => 'Agua, café, insumos'],
            ['nombre' => 'Limpieza', 'descripcion' => 'Artículos de aseo'],
            ['nombre' => 'Varios', 'descripcion' => 'Otros gastos menores'],
        ];

        $categorias = [];
        foreach ($categoriasData as $cat) {
            $categorias[$cat['nombre']] = Categoria::firstOrCreate(['nombre' => $cat['nombre']], $cat);
        }

        if (Caja::count() > 0) {
            return;
        }

        // ==========================================================
        // DATASET DORADO OFICIAL — P-03 CAJA CHICA
        // Fórmula: Saldo derivado = Σ asignaciones - Σ gastos
        // ==========================================================

        // Fondo A: Asignación 200 - Gasto 80 = Saldo 120 Bs (mín. 200) -> ALERTA, brecha 80 Bs
        $fondoA = Caja::create([
            'nombre'        => 'Fondo A',
            'monto_inicial' => 0.00,
            'monto_minimo'  => 200.00,
            'estado'        => 'abierta',
            'user_id'       => $admin->id,
        ]);

        Movimiento::create([
            'caja_id'     => $fondoA->id,
            'tipo'        => 'reposicion',
            'monto'       => 200.00,
            'concepto'    => 'Asignación inicial Fondo A',
            'comprobante' => 'ASG-001',
            'user_id'     => $admin->id,
        ]);

        Movimiento::create([
            'caja_id'      => $fondoA->id,
            'categoria_id' => $categorias['Transporte']->id,
            'tipo'         => 'egreso',
            'monto'        => 80.00,
            'concepto'     => 'Pago de mensajería y transporte',
            'comprobante'  => 'FAC-001',
            'user_id'      => $admin->id,
        ]);

        // Fondo B: Asignación 300 - Gasto 100 = Saldo 200 Bs (mín. 200) -> SIN ALERTA (igualdad)
        $fondoB = Caja::create([
            'nombre'        => 'Fondo B',
            'monto_inicial' => 0.00,
            'monto_minimo'  => 200.00,
            'estado'        => 'abierta',
            'user_id'       => $admin->id,
        ]);

        Movimiento::create([
            'caja_id'     => $fondoB->id,
            'tipo'        => 'reposicion',
            'monto'       => 300.00,
            'concepto'    => 'Asignación inicial Fondo B',
            'comprobante' => 'ASG-002',
            'user_id'     => $admin->id,
        ]);

        Movimiento::create([
            'caja_id'      => $fondoB->id,
            'categoria_id' => $categorias['Material de Oficina']->id,
            'tipo'         => 'egreso',
            'monto'        => 100.00,
            'concepto'     => 'Compra de insumos de oficina',
            'comprobante'  => 'FAC-002',
            'user_id'      => $admin->id,
        ]);

        // Fondo C: Asignación 500 - Gasto 0 = Saldo 500 Bs (mín. NULL) -> SIN ALERTA
        $fondoC = Caja::create([
            'nombre'        => 'Fondo C',
            'monto_inicial' => 0.00,
            'monto_minimo'  => null,
            'estado'        => 'abierta',
            'user_id'       => $admin->id,
        ]);

        Movimiento::create([
            'caja_id'     => $fondoC->id,
            'tipo'        => 'reposicion',
            'monto'       => 500.00,
            'concepto'    => 'Asignación inicial Fondo C',
            'comprobante' => 'ASG-003',
            'user_id'     => $admin->id,
        ]);
    }
}