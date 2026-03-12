{{-- Voy a utilizar mi componente admin layout --}}
@php
        $breadcrumbs = 
            [
                [
                    'name' => 'Dashboard',
                    'href' => route('admin.dashboard')
                ],
                [
                    'name' => 'Categorias',
                    'href' => route('admin.categorias.index')
                ],
                [
                    'name' => 'Actualizar Categoria'
                ]
            ]
@endphp
<x-admin-layout>
    <x-slot name="ubicacion">
    @include('layouts.includes.admin.breadcrumb')
</x-slot>

<x-slot name="action">
    <x-wire-button label="Regresar" primary href="{{route('admin.categorias.index')}}"  icon="arrow-uturn-left" />
</x-slot>
    
{{-- Crear Formulario CREATE --}}
<x-wire-card>
    <x-wire-alert title="Fecha de Creacion: {{$categoria->created_at}} - Ultima Actualizacion: {{$categoria->updated_at}}" info />
    <form action="{{route('admin.categorias.update',$categoria)}}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <x-wire-input label="Categoria" name="nombre" placeholder="Ingrese nombre de categoria" 
        value="{{old('nombre',$categoria->nombre)}}" corner="Ejemplo: PSICOTROPICOS"/>

        <x-wire-textarea label="Descripcion" name="descripcion" placeholder="Ingrese una descripcion de la categoria" 
        value="{{old('descripcion',$categoria->descripcion)}}">{{$categoria->descripcion}}</x-wire-textarea>

        <div class="flex justify-end">
            <x-wire-button  type="submit" label="Actualizar" right-icon="arrow-path" interaction="positive" />
            {{-- <x-button>Guardar</x-button> --}}
        </div>
        
    </form>
</x-wire-card>

</x-admin-layout>