<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    protected $casts = [
    'created_at' => 'date:d/m/Y H:i:s',
    'updated_at' => 'date:d/m/Y H:i:s',
    ];
}
