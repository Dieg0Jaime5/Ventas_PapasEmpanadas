<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\POSController;
use App\Http\Controllers\AdminController;

// ==================== POS ====================
Route::get('/', function(){ 
    return redirect()->route('pos.panel'); 
});

Route::prefix('pos')->group(function(){
    Route::get('/', [POSController::class,'panel'])->name('pos.panel');
    Route::post('/agregar-producto',[POSController::class,'agregarProducto'])->name('pos.agregarProducto');
    Route::post('/finalizar-venta',[POSController::class,'finalizarVenta'])->name('pos.finalizarVenta');
});

// ==================== ADMINISTRADOR ====================

// // Redirigir /admin al panel
// Route::get('/admin', function(){
//     return redirect()->route('admin.panel');
// });

// Prefijo principal /administrador
Route::prefix('administrador')->group(function(){

    // Panel principal admin
    Route::get('/', function(){ 
        return view('administrador.index'); 
    })->name('administrador.index');

    // ----- PRODUCTOS -----
    Route::get('/productos',[AdminController::class,'indexProductos'])->name('admin.productos.index');
    Route::get('/productos/create',[AdminController::class,'createProducto'])->name('admin.productos.create');
    Route::post('/productos',[AdminController::class,'storeProducto'])->name('admin.productos.store');
    Route::get('/productos/{id}/edit',[AdminController::class,'editProducto'])->name('admin.productos.edit');
    Route::put('/productos/{id}',[AdminController::class,'updateProducto'])->name('admin.productos.update');
    Route::delete('/productos/{id}',[AdminController::class,'destroyProducto'])->name('admin.productos.destroy');

    // ----- CLIENTES -----
    Route::get('/clientes',[AdminController::class,'indexClientes'])->name('admin.clientes.index');
    Route::get('/clientes/create',[AdminController::class,'createCliente'])->name('admin.clientes.create');
    Route::post('/clientes',[AdminController::class,'storeCliente'])->name('admin.clientes.store');
    Route::get('/clientes/{id}/edit',[AdminController::class,'editCliente'])->name('admin.clientes.edit');
    Route::put('/clientes/{id}',[AdminController::class,'updateCliente'])->name('admin.clientes.update');
    Route::delete('/clientes/{id}',[AdminController::class,'destroyCliente'])->name('admin.clientes.destroy');

    // ----- VENTAS -----
    Route::get('/ventas',[AdminController::class,'indexVentas'])->name('admin.ventas.index');
    Route::get('/ventas/{id}',[AdminController::class,'showVenta'])->name('admin.ventas.show');

    // ----- ESTADÍSTICAS -----
    Route::get('/estadisticas',[AdminController::class,'estadisticas'])->name('admin.estadisticas');
});

