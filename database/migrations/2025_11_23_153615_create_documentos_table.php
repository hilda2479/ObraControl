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
    Schema::create('documentos', function (Blueprint $table) {
        $table->id();
        // documento que relaciona co obra
        $table->foreignId('obra_id')->constrained('obras')->onDelete('cascade');
        $table->string('nombre');
        $table->string('ruta_archivo');
        $table->string('tipo_archivo')->nullable();

        // esto si se quiere relacionar a alguna fase
        $table->foreignId('fase_id')->nullable()->constrained('fases')->onDelete('set null');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documentos');
    }
};
