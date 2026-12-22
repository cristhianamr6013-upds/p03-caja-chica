<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cajas', function (Blueprint $table) {
            $table->unique('nombre', 'uq_cajas_nombre');
        });
        DB::statement('ALTER TABLE movimientos ADD CONSTRAINT chk_movimientos_monto_pos CHECK (monto > 0)');
        DB::statement('ALTER TABLE cajas ADD CONSTRAINT chk_cajas_monto_minimo_nonneg CHECK (monto_minimo IS NULL OR monto_minimo >= 0)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE movimientos DROP CHECK chk_movimientos_monto_pos');
        DB::statement('ALTER TABLE cajas DROP CHECK chk_cajas_monto_minimo_nonneg');
        Schema::table('cajas', function (Blueprint $table) {
            $table->dropUnique('uq_cajas_nombre');
        });
    }
};
