<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    protected $table = 'libros';
    protected $fillable = ['titulo', 'anio_publicacion', 'id_categoria'];

    // Un libro pertenece a una categoría (Relación N:1)
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    // Un libro puede tener muchos autores (Relación N:N)
    // Se usa la tabla pivote libro_autor definida en el diagrama
    public function autores()
    {
        return $this->belongsToMany(Autor::class, 'libro_autor', 'id_libro', 'id_autor');
    }
}