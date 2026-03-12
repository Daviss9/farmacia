<?php

use App\Models\Catalogo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/catalogos',function(Request $request){
    return Catalogo::select('id','producto','codigo_sig')
    //Cuando el usuario teclea la busqueda
    ->when($request->search, function($query,$search)
    {
        $query->where('producto','like',"%{$search}%")
              ->orWhere('codigo_med','like',"%{$search}%")
              ->orWhere('codigo_sig','like',"%{$search}%");
    })
    // Si el usuario selecciona
    ->when(
        $request->exists('selected'),
        fn($query) => $query->whereIn('id',$request->input('selected',[])),
        fn($query) => $query->limit(10)
    )->get();        
})->name('api.catalogos.index');