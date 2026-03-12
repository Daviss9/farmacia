<?php

namespace App\Livewire\Admin;

use App\Models\Catalogo;
use Livewire\Component;

class ProductoCreate extends Component
{
    public $catalogo_id,$sismed,$siga,$tipo,$petitorio,$producto,$ff;
    public function updated($property, $value)
    {
        if($property == 'catalogo_id'){
            $catalogo = Catalogo::find($value);
            if($catalogo){
                $this->sismed = $catalogo->codigo_med;
                $this->siga = $catalogo->codigo_sig;
                $this->tipo = $catalogo->tipo;
                $this->petitorio = $catalogo->petitorio;
                $this->producto = $catalogo->producto;
                $this->ff = $catalogo->ff;
            }
        }
    }
    public function save()
    {
        dd($this->ff);
    }
    public function render()
    {
        return view('livewire.admin.producto-create');
    }
}
