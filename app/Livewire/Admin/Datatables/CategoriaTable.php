<?php

namespace App\Livewire\Admin\Datatables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Categoria;

class CategoriaTable extends DataTableComponent
{
    protected $model = Categoria::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),
            Column::make("Nombre", "nombre")
                ->sortable()->searchable(),
            Column::make("Descripcion", "descripcion")
                ->sortable()->searchable(),
            // Column::make("Created at", "created_at")
            //     ->sortable(),
            Column::make("Ultima Actualizacion", "updated_at")
                ->sortable(),
            Column::make("Acciones")
                ->label(function($row){
                    return view('admin.categorias.actions',['categoria'=>$row]);
            })
        ];
    }
}
