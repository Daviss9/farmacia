{{-- Voy a utilizar mi componente admin layout --}}
@php
        $breadcrumbs = 
            [
                [
                    'name' => 'Dashboard',
                    'href' => route('admin.dashboard')
                ],
                [
                    'name' => 'Catalogos'
                ]
            ]
@endphp

<x-admin-layout>

<x-slot name="ubicacion">
    @include('layouts.includes.admin.breadcrumb')
</x-slot>

{{-- <x-slot name="action">
    <x-wire-button label="Nuevo Registro" blue href="{{route('admin.categorias.create')}}"  right-icon="plus" />
</x-slot> --}}
    

    {{-- Vamos a llamar al componente DataTable--}}
    @livewire('admin.datatables.catalogo-table')
    
    @push('js')
    <script>
        forms = document.querySelectorAll('.delete-form');

        forms.forEach(form => {
            form.addEventListener('submit',function(e){
                e.preventDefault();

                //Inicio Alert
                Swal.fire({
                title: "Estas seguro?",
                text: "No podras revertir esta accion!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, eliminar!",
                cancelButtonText: "Cancelar!"
                
                }).then((result) => {
                if (result.isConfirmed) {
                    //Ejecutamos el evento submit
                    form.submit();
                }
                });
                //Final Alert
            });
        });
    </script>
    @endpush

</x-admin-layout>