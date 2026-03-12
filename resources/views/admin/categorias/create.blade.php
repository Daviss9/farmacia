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
                    'name' => 'Nueva Categoria'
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
    <form action="{{route('admin.categorias.store')}}" method="POST" class="space-y-4">
        @csrf
        <x-wire-input label="Categoria" name="nombre" placeholder="Ingrese nombre de categoria" value="{{old('nombre')}}" corner="Ejemplo: PSICOTROPICOS"/>
        <x-wire-textarea label="Descripcion" name="descripcion" placeholder="Ingrese una descripcion de la categoria">
            {{old('descripcion')}}
        </x-wire-textarea>

        <div class="flex justify-end">
            <x-wire-button  type="submit" label="Guardar" right-icon="check" interaction="positive" />
        </div>
    </form>
</x-wire-card>
</x-admin-layout>