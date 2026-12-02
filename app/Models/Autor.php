<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autor extends Model
{
    protected $table = 'autor';
    protected $fillable = ['nombre', 'apellidos', 'nacionalidad', 'fecha_nacimiento'];

    public function libros()
    {
        return $this->hasMany(Libro::class);
    }
}
