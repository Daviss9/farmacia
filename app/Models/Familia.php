<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SubFamilia;

class Familia extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    public function subfamilias() {
    return $this->hasMany(Subfamilia::class);
}
}
