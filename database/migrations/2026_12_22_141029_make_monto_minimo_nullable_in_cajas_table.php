<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cajas', function (Blueprint $table) {
            $table->decimal('monto_minimo', 12, 2)->nullable()->default(null)->change();
        });

        // RN-04 y RN-05: alerta estricta y exclusión explícita de NULL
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
              AND monto_minimo IS NOT NULL
              AND saldo_actual < monto_minimo
        ");
    }

    public function down(): void
    {
        Schema::table('cajas', function (Blueprint $table) {
            $table->decimal('monto_minimo', 12, 2)->default(0)->change();
        });
    }
};