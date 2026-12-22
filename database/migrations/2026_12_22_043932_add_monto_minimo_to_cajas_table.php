<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cajas', function (Blueprint $table) {
            $table->decimal('monto_minimo', 12, 2)->default(0)->after('monto_inicial');
        });

        // Actualizar la vista SQL para incluir monto_minimo
        DB::statement("
            CREATE OR REPLACE VIEW v_saldo_caja AS
            SELECT 
                c.id AS caja_id,
                c.nombre,
                c.estado,
                c.monto_inicial,
                c.monto_minimo,
                COALESCE(SUM(CASE WHEN m.tipo = 'reposicion' THEN m.monto ELSE 0 END), 0) AS total_reposiciones,
                COALESCE(SUM(CASE WHEN m.tipo = 'egreso' THEN m.monto ELSE 0 END), 0) AS total_egresos,
                (c.monto_inicial 
                 + COALESCE(SUM(CASE WHEN m.tipo = 'reposicion' THEN m.monto ELSE 0 END), 0) 
                 - COALESCE(SUM(CASE WHEN m.tipo = 'egreso' THEN m.monto ELSE 0 END), 0)) AS saldo_actual
            FROM cajas c
            LEFT JOIN movimientos m ON c.id = m.caja_id
            GROUP BY c.id, c.nombre, c.estado, c.monto_inicial, c.monto_minimo
        ");
    }

    public function down(): void
    {
        Schema::table('cajas', function (Blueprint $table) {
            $table->dropColumn('monto_minimo');
        });
    }
};