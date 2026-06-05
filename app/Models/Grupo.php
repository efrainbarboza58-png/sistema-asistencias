<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $fillable = [
        'semestre',
        'grupo'
    ];

    public function alumnos()
    {
        return $this->hasMany(Alumno::class);
    }
}