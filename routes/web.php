<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AterroController;

Route::get('/', function () {
    return redirect('/tonelagem');
});

Route::get('/tonelagem', [AterroController::class, 'index']);
Route::post('/calc_tonelagem', [AterroController::class, 'calculosCaminhao'])->name('calc.tonelagem');
