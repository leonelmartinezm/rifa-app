<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RaffleController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí es donde puedes registrar las rutas web para tu aplicación. Estas
| rutas son cargadas por el RouteServiceProvider y contienen el grupo
| de middleware "web". ¡Ahora crea algo genial!
|
*/

// Rutas públicas de la rifa
Route::get('/', [RaffleController::class, 'index'])->name('raffle.index');
Route::post('/raffle/buy/{number}', [RaffleController::class, 'store'])->name('raffle.buy.store');

// Rutas de Autenticación
// Esto crea automáticamente las rutas para login, register, logout, etc.
Auth::routes();

// Rutas protegidas para el panel de administración
// El middleware 'auth' asegura que el usuario esté autenticado para acceder.
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::delete('/dashboard/{id}', [DashboardController::class, 'destroy'])->name('dashboard.destroy');
    Route::post('/dashboard/confirm-reset', [DashboardController::class, 'confirmReset'])->name('dashboard.confirm-reset');
    Route::post('/api/raffle/draw-winner', [DashboardController::class, 'drawWinner']);
});
