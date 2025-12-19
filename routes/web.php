<?php

use App\Http\Controllers\{
    VotacionController, 
    VotoController, 
    ResultadoController, 
    PerfilController
};
use Illuminate\Support\Facades\Route;

// Página de inicio
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rutas de autenticación (Laravel Breeze)
require __DIR__.'/auth.php';

// Rutas protegidas por autenticación
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Votaciones (acceso público para usuarios autenticados)
    Route::get('/votaciones', [VotacionController::class, 'index'])->name('votaciones.index');
    
    // RF04-RF10: Rutas exclusivas de administrador (DEBEN IR ANTES de las rutas con parámetros)
    Route::middleware('admin')->group(function () {
        // CRUD de votaciones
        Route::get('/votaciones/create', [VotacionController::class, 'create'])->name('votaciones.create');
        Route::post('/votaciones', [VotacionController::class, 'store'])->name('votaciones.store');
        Route::get('/votaciones/{votacion}/edit', [VotacionController::class, 'edit'])->name('votaciones.edit');
        Route::put('/votaciones/{votacion}', [VotacionController::class, 'update'])->name('votaciones.update');
        Route::delete('/votaciones/{votacion}', [VotacionController::class, 'destroy'])->name('votaciones.destroy');
        
        // RF10: Exportar resultados
        Route::get('/resultados/{votacion}/exportar', [ResultadoController::class, 'exportar'])
            ->name('resultados.exportar');
    });
    
    // Rutas con parámetros (DEBEN IR DESPUÉS de las rutas específicas)
    Route::get('/votaciones/{votacion}', [VotacionController::class, 'show'])->name('votaciones.show');
    
    // RF05: Votar
    Route::post('/votaciones/{votacion}/votar', [VotoController::class, 'votar'])->name('votaciones.votar');
    
    // RF09: Ver resultados
    Route::get('/resultados/{votacion}', [ResultadoController::class, 'show'])->name('resultados.show');
    
    // RF11-RF12: Perfil e historial
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::patch('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::get('/perfil/historial', [PerfilController::class, 'historial'])->name('perfil.historial');
});
