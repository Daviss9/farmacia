<div>
    <x-wire-card>
        <form wire:submit="save" class="space-y-4">
        @csrf
            <x-wire-select
                    label="Catalogo Nacional de Medicamentos"
                    corner="Busque por nombre de producto o codigo sismed/siga"
                    wire:model.live="catalogo_id"
                    placeholder="Seleccione un producto..."
                    :async-data="[
                        'api' => route('api.catalogos.index'),
                        'method' =>'POST',
                    ]"
                    option-value="id"
                    option-label="producto"
                    option-description="codigo_med"
                    />
            <x-wire-input label="Producto" wire:model="producto" readonly />
            <div class="grid lg:grid-cols-5 gap-4">
                <x-wire-input label="Sismed" wire:model="sismed" readonly />
                <x-wire-input label="Siga" wire:model="siga" readonly />
                <x-wire-input label="Tipo" wire:model="tipo" readonly />
                <x-wire-input label="Petitorio" wire:model="petitorio" readonly />
                
                {{-- @if ($petitorio == 'P')
                    <x-wire-toggle id="color-info" name="toggle" label="Info" info xl checked />
                @else
                    <x-wire-toggle id="color-info" name="toggle" label="Info" info xl />
                @endif --}}
                <x-wire-input label="Forma" wire:model="ff" readonly />
            </div>
            <div class="flex justify-end"> 
            <x-wire-button 
            type="submit"
            spinner="save"
            label="Guardar Compra" 
            info 
            icon="check" />
         </div>
        </form>
    </x-wire-card>
    
</div>
