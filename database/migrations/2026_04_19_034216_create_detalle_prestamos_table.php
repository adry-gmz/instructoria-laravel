<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_prestamos', function (Blueprint $table) {
            $table->id();
            // Llaves foráneas 
            $table->foreignId('id_prestamo')->constrained('prestamos')->onDelete('cascade');
            $table->foreignId('id_libro')->constrained('libros')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_prestamos');
    }
};