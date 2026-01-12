<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cv extends Model
{
    protected $fillable = [
        'persona_id',
        'estado',
        'bloqueado_por',
        'bloqueado_en',
        'created_by',
        'updated_by'
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function formaciones()
    {
        return $this->hasMany(Formacion::class);
    }

    public function cursos()
    {
        return $this->hasMany(Curso::class);
    }

    public function experiencias()
    {
        return $this->hasMany(Experiencia::class);
    }

    public function referencias()
    {
        return $this->hasMany(Referencia::class);
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function comentarios()
    {
        return $this->hasMany(Comentario::class);
    }
}

