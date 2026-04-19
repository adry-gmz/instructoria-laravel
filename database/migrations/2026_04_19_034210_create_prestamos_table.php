<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            // Relación con la tabla users (Usuaries en el diagrama) [cite: 27]
            $table->foreignId('id_usuario')->constrained('users')->onDelete('cascade');
            $table->date('fecha_prestamos'); // Respetando nombre del diagrama [cite: 15]
            $table->date('fecha_devolucion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};