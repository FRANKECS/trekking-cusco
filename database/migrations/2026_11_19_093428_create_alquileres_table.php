<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alquileres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->foreignId('personal_almacen_id')->constrained('personal_almacen');
            $table->dateTime('fecha_salida');
            $table->dateTime('fecha_retorno');
            $table->string('equipo_detalle', 200);
            $table->enum('estado', ['pendiente', 'confirmado', 'devuelto', 'cancelado'])
                  ->default('pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alquileres');
    }
};