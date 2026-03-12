<?php

use App\Http\Controllers\Admin\CatalogoController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.dashboard');
})->name('dashboard');

Route::resource('categorias', CategoriaController::class)->except(['show']);
Route::resource('productos', ProductoController::class)->except(['show']);
Route::resource('catalogos', CatalogoController::class)->except(['show','edit','update']);

