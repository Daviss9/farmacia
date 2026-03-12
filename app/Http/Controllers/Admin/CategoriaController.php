<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.categorias.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categorias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        // Validacion
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre',
            'descripcion' => 'nullable|string|max:255',
        ]);
        //dd($data);
        // Convertir a mayúsculas
        $data = array_map('strtoupper', $data);
        $categoria = Categoria::create($data);
        //Variable de sesion de tipo flash
        session()->flash('swal',[
                    'title'=> "Exito!",
                    'text'=> 'La categoria: '.$categoria->nombre.' a sido registrada',
                    'icon'=> "success"
        ]);
        return redirect()->route('admin.categorias.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categoria $categoria)
    {
        return view('admin.categorias.edit', compact('categoria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre,' . $categoria->id,
            'descripcion' => 'nullable|string|max:255',
        ]);
        // Convertir a mayúsculas
        $data = array_map('strtoupper', $data);
        $categoria->update($data);
        //Variable de sesion de tipo flash
        session()->flash('swal',[
                    'title'=> "Actualizacion!",
                    'text'=> 'La categoria: '.$categoria->nombre.' a sido actualizada',
                    'icon'=> "info"
        ]);
        return redirect()->route('admin.categorias.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        //
    }
}
