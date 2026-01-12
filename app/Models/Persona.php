<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $fillable = [
        'nombre_completo',
        'lugar_nacimiento',
        'fecha_nacimiento',
        'nacionalidad',
        'documento_identidad',
        'direccion',
        'zona',
        'telefono',
        'nit',
        'email',
        'created_by'
    ];

    public function cv()
    {
        return $this->hasOne(Cv::class);
    }
}

