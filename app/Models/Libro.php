<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = 'libro';
    protected $fillable = ['autor_id', 'titulo', 'isbn', 'anio_publicacion', 'paginas', 'sinopsis'];

    public function autor()
    {
        return $this->belongsTo(Autor::class, 'autor_id');
    }
}
