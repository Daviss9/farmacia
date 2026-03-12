{{-- Voy a utilizar mi componente admin layout --}}
@php
        $breadcrumbs = 
            [
                [
                    'name' => 'Dashboard',
                    'href' => route('admin.dashboard')
                ],
                [
                    'name' => 'Productos',
                    'href' => route('admin.productos.index')
                ],
                [
                    'name' => 'Nuevo Producto'
                ]

            ]
@endphp

<x-admin-layout>
    <x-slot name="ubicacion">
    @include('layouts.includes.admin.breadcrumb')
</x-slot>

<x-slot name="action">
    <x-wire-button label="Regresar" primary href="{{route('admin.productos.index')}}"  icon="arrow-uturn-left" />
</x-slot>
    {{-- Llamamos a nuestro componente de Livewire para crear un producto     --}}
    @livewire('admin.producto-create')

{{-- Crear Formulario CREATE --}}
{{-- <x-wire-card>
    <form action="{{route('admin.productos.store')}}" method="POST" class="space-y-4">
        @csrf
        <x-wire-select
                    label="Catalogo Nacional de Medicamentos"
                    wire:model.live="purchase_order_id"
                    placeholder="Seleccione un producto..."
                    :async-data="[
                        'api' => route('api.catalogos.index'),
                        'method' =>'POST',
                    ]"
                    option-label="producto"
                    option-value="id"
                    option-description="descripcion"
                />
        <x-wire-input label="Producto" name="nombre" placeholder="Ingrese nombre de producto" value="{{old('nombre')}}" corner="Ejemplo: PSICOTROPICOS"/>
        <x-wire-textarea label="Descripcion" name="descripcion" placeholder="Ingrese una descripcion del producto">
            {{old('descripcion')}}
        </x-wire-textarea>

        <div class="flex justify-end">
            <x-wire-button  type="submit" label="Guardar" right-icon="check" interaction="positive" />
        </div>
    </form>
</x-wire-card> --}}
</x-admin-layout>