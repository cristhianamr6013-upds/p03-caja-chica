<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW v_saldo_caja AS
            SELECT 
                c.id AS caja_id,
                c.nombre,
                c.estado,
                c.monto_inicial,
                COALESCE(SUM(CASE WHEN m.tipo = 'reposicion' THEN m.monto ELSE 0 END), 0) AS total_reposiciones,
                COALESCE(SUM(CASE WHEN m.tipo = 'egreso' THEN m.monto ELSE 0 END), 0) AS total_egresos,
                (c.monto_inicial 
                 + COALESCE(SUM(CASE WHEN m.tipo = 'reposicion' THEN m.monto ELSE 0 END), 0) 
                 - COALESCE(SUM(CASE WHEN m.tipo = 'egreso' THEN m.monto ELSE 0 END), 0)) AS saldo_actual
            FROM cajas c
            LEFT JOIN movimientos m ON c.id = m.caja_id
            GROUP BY c.id, c.nombre, c.estado, c.monto_inicial
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS v_saldo_caja");
    }
};
