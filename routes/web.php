<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SolicitudController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Rutas que requieren autenticación
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // ------------------------------------
    // Dashboard (cualquiera autenticado)
    // ------------------------------------
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ------------------------------------
    // Productos
    // - index, show => cualquier usuario autenticado
    // - create/store/edit/update/destroy => solo 'puedeAdministrar'
    // ------------------------------------
    Route::get('productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('productos/{producto}', [ProductoController::class, 'show'])->name('productos.show');

    Route::middleware(['puedeAdministrar'])->group(function () {
        Route::get('productos/create', [ProductoController::class, 'create'])->name('productos.create');
        Route::post('productos', [ProductoController::class, 'store'])->name('productos.store');
        Route::get('productos/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
        Route::put('productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
        Route::delete('productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');
    });

    // ------------------------------------
    // Solicitudes
    // - Todos los usuarios autenticados pueden crear y ver sus solicitudes
    // - Admin (puedeAdministrar) puede ver todas y aceptar/rechazar
    // ------------------------------------

    // Ver lista (si admin verá todas; si normal verá solo las suyas — lo controla el controlador)
    Route::get('solicitudes', [SolicitudController::class, 'index'])->name('solicitudes.index');

    // Form para crear (opcional; puedes usar /solicitudes/create o un modal desde productos)
    Route::get('solicitudes/create', [SolicitudController::class, 'create'])->name('solicitudes.create');
    Route::post('solicitudes', [SolicitudController::class, 'store'])->name('solicitudes.store');

    // Aceptar / Rechazar — solo admin
    Route::middleware(['puedeAdministrar'])->group(function () {
        // <-- Usamos 'aceptar' porque tu controlador tiene el método aceptar()
        Route::post('solicitudes/{id}/aceptar', [SolicitudController::class, 'aceptar'])->name('solicitudes.aceptar');
        Route::post('solicitudes/{id}/rechazar', [SolicitudController::class, 'rechazar'])->name('solicitudes.rechazar');
    });

});
