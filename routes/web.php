<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CajaController;

Route::get('/', function () {
    return redirect()->route('cajas.index');
});

Route::get('/cajas', [CajaController::class, 'index'])->name('cajas.index');
Route::post('/cajas', [CajaController::class, 'store'])->name('cajas.store');