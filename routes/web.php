<?php

use App\Http\Controllers\Admin\ConfiguracionController;
use App\Http\Controllers\BuscadorController;
use App\Http\Controllers\ImportarEntregadosController; // <-- NUEVO CONTROLADOR
use Illuminate\Support\Facades\Route;

// Buscador público
Route::get('/', [BuscadorController::class, 'index'])->name('home');

// Búsqueda pública: máximo 20 intentos por minuto por IP
Route::post('/buscar', [BuscadorController::class, 'buscar'])
    ->middleware('throttle:20,1')
    ->name('buscador.buscar');

// Rutas protegidas por login (dashboard de usuarios normales)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

// Panel de administración
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [ConfiguracionController::class, 'dashboard'])->name('dashboard');

    // WhatsApp
    Route::get('/whatsapp', [ConfiguracionController::class, 'whatsappForm'])->name('whatsapp.form');
    Route::post('/whatsapp', [ConfiguracionController::class, 'whatsappGuardar'])->name('whatsapp.guardar');

    // Tasa BCV
    Route::get('/tasa-bcv', [ConfiguracionController::class, 'tasaBcvForm'])->name('tasa.form');
    Route::post('/tasa-bcv', [ConfiguracionController::class, 'tasaBcvGuardar'])->name('tasa.guardar');
    Route::post('/tasa-bcv/actualizar', [ConfiguracionController::class, 'tasaBcvActualizarAhora'])->name('tasa.actualizar');

    // Consultar deuda
    Route::get('/consultar', [ConfiguracionController::class, 'consultarForm'])->name('consultar.form');
    Route::post('/consultar', [ConfiguracionController::class, 'consultar'])->name('consultar');

    // Importar Excel (Depositados)
    Route::get('/importar', [ConfiguracionController::class, 'importarForm'])->name('importar.form');
    Route::post('/importar', [ConfiguracionController::class, 'importar'])->name('importar');

    // ==========================================
    // NUEVAS RUTAS: IMPORTAR EXCEL (ENTREGADOS)
    // ==========================================
    Route::get('/importar-entregados', [ImportarEntregadosController::class, 'index'])->name('importar.entregados.form');
    Route::post('/importar-entregados', [ImportarEntregadosController::class, 'store'])->name('importar.entregados');
});

require __DIR__.'/settings.php';