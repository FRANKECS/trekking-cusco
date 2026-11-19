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
        Schema::create('alquileres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained()->restrictOnDelete();
            $table->foreignId('personal_almacen_id')
                  ->constrained('personal_almacen')->restrictOnDelete();
            $table->dateTime('fecha_salida');
            $table->dateTime('fecha_retorno');
            $table->string('equipo_detalle', 200);
            $table->enum('estado', ['reservado', 'entregado', 'devuelto', 'cancelado'])
                  ->default('reservado');
            $table->timestamps();

            $table->index(['personal_almacen_id', 'fecha_salida']);
            $table->index(['cliente_id', 'fecha_salida']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alquileres');
    }
};