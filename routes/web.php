<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\EmpleatController;

Route::get('/empleats', [EmpleatController::class, 'index'])->name('empleats.index');

Route::get('/empleats/departament/{departament}', [EmpleatController::class, 'perDepartament'])
    ->name('empleats.departament');
