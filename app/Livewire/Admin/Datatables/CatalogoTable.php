<?php

namespace App\Livewire\Admin\Datatables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

use App\Models\Catalogo;

class CatalogoTable extends DataTableComponent
{
    protected $model = Catalogo::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
    }

    public function columns(): array
    {
        return [
            // Column::make("Id", "id")
            //     ->sortable(),
            Column::make("SISMED", "codigo_med")
                ->sortable()->searchable(),
            Column::make("SIGA", "codigo_sig")
                ->sortable()->searchable(),
            Column::make("Tipo", "tipo")
            ->sortable(),
            Column::make("Petitorio", "petitorio")
            ->sortable(),
            column::make("Producto", "producto")
                ->sortable()->searchable(),
            // Column::make("Producto", "fullname")
            //     ->sortable(),
            // Column::make("Presentaci", "presentaci")
            //     ->sortable(),
            // Column::make("Concentrac", "concentrac")
            //     ->sortable(),
            // Column::make("Producto", "fullname")
            // ->sortable()->searchable(),
            // Column::make("Ff", "ff")
            //     ->sortable(),
            // Column::make("Estrategic", "estrategic")
            //     ->sortable(),
          
            //     ->sortable(),
            // Column::make("Activo", "activo")
            //     ->sortable(),
            // Column::make("Fechaupd", "fechaupd")
            //     ->sortable(),
            // Column::make("Mednarcot", "mednarcot")
            //     ->sortable(),
            // Column::make("Codigo pto", "codigo_pto")
            //     ->sortable(),
            Column::make("Estado", "estado")
                ->sortable(),
            // Column::make("Atrib", "atrib")
            //     ->sortable(),
            // Column::make("Created at", "created_at")
            //     ->sortable(),
            // Column::make("Updated at", "updated_at")
            //     ->sortable(),
        ];
    }
    public function query(): Builder
    {
        return Catalogo::query()
        ->selectRaw("*, CONCAT(medicament, ' ', concentrac, ' ', ff) as fullname");
    }
}
