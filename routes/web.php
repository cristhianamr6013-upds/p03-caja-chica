<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\MovimientoController;

Route::get('/', function () {
    return redirect()->route('cajas.index');
});

Route::get('/cajas', [CajaController::class, 'index'])->name('cajas.index');
Route::post('/cajas', [CajaController::class, 'store'])->name('cajas.store');
Route::post('/movimientos/asignacion', [MovimientoController::class, 'storeAsignacion'])->name('movimientos.asignacion');
Route::post('/movimientos/gasto', [MovimientoController::class, 'storeGasto'])->name('movimientos.gasto');
Route::patch('/cajas/{id}/monto-minimo', [CajaController::class, 'updateMontoMinimo'])->name('cajas.monto_minimo');