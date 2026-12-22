<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW v_alertas_caja AS
            SELECT 
                caja_id,
                nombre,
                estado,
                monto_minimo,
                saldo_actual,
                (monto_minimo - saldo_actual) AS brecha
            FROM v_saldo_caja
            WHERE estado = 'abierta'
              AND saldo_actual < monto_minimo
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS v_alertas_caja");
    }
};