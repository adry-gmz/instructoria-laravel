<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';
    protected $fillable = ['nombre'];

    // Una categoría tiene muchos libros (Relación 1:N)
    public function libros()
    {
        return $this->hasMany(Libro::class, 'id_categoria');
    }
}