<?php

namespace App\Models;

use App\Models\SubFamilia;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'codigo_med',
        'medicament',
        'presentaci',
        'concentrac',
        'tipo',
        'petitorio',
        'ff',
        'estrategic',
        'estvta',
        'factper',
        'trazad_nac',
        'razad_loc',
        'ps',
        'cs',
        'hi',
        'activo',
        'fechaupd',
        'mednarcot',
        'codigo_pto',
        'codigo_sig',
        'estado',
        'atrib',
        // Campos de Producto
        'precio',
        'stock',
        'barcode',
        'sku',
        'descripcion',
        // Relaciones
        'categoria_id',
        'subfamilia_id'
    ];

    public function subFamilia() {
        return $this->belongsTo(SubFamilia::class);
    }
}
