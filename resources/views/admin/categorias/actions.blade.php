<div class="flex items-center space-x-2">
    <x-wire-button blue rounded="3xl" right-icon="pencil" href="{{route('admin.categorias.edit',$categoria)}}">
        Editar
    </x-wire-button>
    {{-- Formulario para Eliminar --}}
    <form method="POST" class="delete-form"
    action="{{route('admin.categorias.destroy',$categoria)}}">
        @csrf
        @method('DELETE')
        <x-wire-button type="submit" red rounded="3xl" right-icon="trash">
            Eliminar
        </x-wire-button>
    </form>
</div>