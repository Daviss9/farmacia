<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubFamilia extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'familia_id'
    ];

    public function familia() {
        return $this->belongsTo(Familia::class);
    }

    public function Productos() {
        return $this->hasMany(Producto::class);
    }   
}
