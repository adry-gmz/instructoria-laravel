<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    use HasFactory;

    protected $table = 'prestamos';
    protected $fillable = ['id_usuario', 'fecha_prestamos', 'fecha_devolucion'];

    // Un préstamo pertenece a un usuario (Relación N:1)
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    // Un préstamo tiene muchos detalles (Libros prestados)
    public function detalles()
    {
        return $this->hasMany(DetallePrestamo::class, 'id_prestamo');
    }
}