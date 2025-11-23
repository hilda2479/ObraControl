<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('obras', function (Blueprint $table) {
            $table->id(); // ID único para la obra (1, 2, 3...)

            // Para saber qué usuario registró la obra.
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

        // Contiene los datos que desarrollan la obra //
            $table->string('nombre'); // Nombre del proyecto
            $table->text('ubicacion')->nullable(); // Ubicación
            $table->string('cliente'); // Nombre del cliente
            $table->date('fecha_inicio'); // Fecha de inicio
            $table->date('fecha_estimada_termino'); // Fecha de término

            // contiene presupuestos //
            $table->decimal('coste_estimado', 10, 2)->default(0.00);
            $table->decimal('coste_actual', 10, 2)->default(0.00); // Se actualizará después
            $table->integer('avance')->default(0); // Porcentaje de avance (0-100)

            // Estado (Tu Requisito)
            $table->string('estado')->default('En Progreso'); // Ej: En Progreso, Pausado, Completado

            $table->timestamps(); // Crea las columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('obras');
    }
};
