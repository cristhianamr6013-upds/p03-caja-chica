<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('arqueos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caja_id')->constrained('cajas')->onDelete('restrict');
            $table->decimal('saldo_sistema', 12, 2);
            $table->decimal('saldo_fisico', 12, 2);
            $table->decimal('diferencia', 12, 2);
            $table->text('observaciones')->nullable();
            $table->timestamp('fecha_arqueo')->useCurrent();
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arqueos');
    }
};