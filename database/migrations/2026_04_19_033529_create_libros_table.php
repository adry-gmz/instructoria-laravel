<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->string('titulo'); // Campo título del diagrama [cite: 20]
            $table->integer('anio_publicacion'); // Atributo solicitado
            
            // Definición de Llave Foránea 
            // Nota: El campo debe llamarse id_categoria según el diagrama [cite: 20]
            $table->foreignId('id_categoria')->constrained('categorias')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};