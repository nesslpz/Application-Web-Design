<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperheroeController;
use App\Http\Controllers\ProductController;   
Route::get('/', function () {
    return view('welcome');
});

// Route::get('superheroes', [SuperheroeController::class, 'index']);
  
// Ruta principal (opcional, pero buena práctica) 
Route::get('/', function () { 
return redirect()->route('products.index'); 
}); 
// Ruta de recurso completa para productos 
Route::resource('products', ProductController::class);
