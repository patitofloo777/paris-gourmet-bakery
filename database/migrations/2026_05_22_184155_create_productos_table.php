<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Campo para el nombre del producto
            $table->text('descripcion')->nullable(); // Descripción del pan o bebida
            $table->decimal('precio', 8, 2); // Precio con centavos
            $table->text('imagen')->nullable(); // Guardará los links largos de Unsplash
            $table->string('categoria'); // 'pan', 'reposteria' o 'bebidas'
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('productos'); }

};
