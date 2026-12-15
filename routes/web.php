<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\EmpleatController;

Route::get('/empleats', [EmpleatController::class, 'index'])->name('empleats.index');

Route::get('/empleats/departament/{departament}', [EmpleatController::class, 'perDepartament'])
    ->name('empleats.departament');

use App\Http\Controllers\ProducteController;

Route::get('/productes', [ProducteController::class, 'index'])->name('productes.index');

Route::get('/productes/plataforma/{plataforma}', [ProducteController::class, 'perPlataforma'])
    ->name('productes.plataforma');
