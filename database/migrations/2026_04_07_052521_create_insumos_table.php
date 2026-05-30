<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('insumos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('cantidad');
            $table->date('fecha_entrada');
            $table->date('fecha_caducidad');
            $table->string('estado');
            $table->timestamps(); //
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('insumos');
    }
};
