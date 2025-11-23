<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ObraController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ColaboradorController;
use App\Models\Colaborador;
use App\Http\Controllers\CostoController;
use App\Http\Controllers\FaseController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\CheckoutController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [ObraController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/obras/{id}/editar', [ObraController::class, 'edit'])
        ->name('obras.edit.manual');

    Route::put('/obras/{id}/actualizar', [ObraController::class, 'update'])
        ->name('obras.update.manual');

    Route::delete('/obras/{id}/eliminar', [ObraController::class, 'destroy'])
        ->name('obras.destroy.manual');

    Route::post('/obras/{obra}/asignar-colaborador', [ObraController::class, 'asignarColaborador'])
        ->name('obras.asignar_colaborador');

    Route::delete('/obras/{obra}/colaborador/{colaborador}', [ObraController::class, 'eliminarColaborador'])
        ->name('obras.eliminar_colaborador');

    Route::post('/obras/{obra}/costos', [CostoController::class, 'store'])
        ->name('costos.store');

    Route::post('/obras/{obra}/fases', [FaseController::class, 'store'])
        ->name('fases.store');

    Route::post('/obras/{obra}/documentos', [DocumentoController::class, 'store'])
        ->name('documentos.store');
});
Route::resource('obras', ObraController::class)
    ->except(['edit', 'update', 'destroy'])
    ->middleware(['auth', 'verified']);

Route::delete('/eliminar-colaborador/{id}', [ColaboradorController::class, 'destroy'])
    ->name('colaborador.delete.manual')
    ->middleware(['auth', 'verified']);

Route::resource('colaboradores', ColaboradorController::class)
    ->middleware(['auth', 'verified']);

Route::middleware(['auth', 'verified'])->group(function () {

    Route::patch('/fases/{fase}', [FaseController::class, 'update'])
        ->name('fases.update');
    
    Route::delete('/fases/{fase}', [FaseController::class, 'destroy'])
        ->name('fases.destroy');
});

Route::delete('/documentos/{id}', [DocumentoController::class, 'destroy'])
    ->name('documentos.destroy')
    ->middleware(['auth', 'verified']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/planes', [PlanController::class, 'index'])
        ->name('planes.index');

    Route::get('/checkout/{plan}', [CheckoutController::class, 'index'])
        ->name('checkout.index');
    
    Route::post('/checkout/procesar', [CheckoutController::class, 'procesar'])
        ->name('checkout.procesar');
});


Route::post('/notifications/mark-all-read', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return back();
})->name('notifications.readAll')->middleware('auth');

Route::view('/terms', 'terms')->name('terms.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';