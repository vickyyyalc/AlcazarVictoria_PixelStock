
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmpleatController;
use App\Http\Controllers\ProducteController;
use App\Http\Controllers\CategoriaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Empleats
    Route::get('/empleats', [EmpleatController::class, 'index'])->name('empleats.index');
    Route::get('/empleats/departament/{departament}', [EmpleatController::class, 'perDepartament'])->name('empleats.departament');

    // Productes
    Route::get('/productes', [ProducteController::class, 'index'])->name('productes.index');
    Route::get('/productes/plataforma/{plataforma}', [ProducteController::class, 'perPlataforma'])->name('productes.plataforma');

    // Categories
    Route::get('/categories', [CategoriaController::class, 'index'])->name('categories.index');
    Route::get('/productes/categoria/{categoria}', [ProducteController::class, 'perCategoria'])->name('productes.categoria');

});

require __DIR__.'/auth.php';
