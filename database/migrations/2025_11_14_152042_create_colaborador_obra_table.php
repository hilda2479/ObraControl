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
    Schema::create('colaborador_obra', function (Blueprint $table) {

        // Obra
        $table->foreignId('obra_id')->constrained('obras')->onDelete('cascade');
        // Colaborador
        $table->foreignId('colaborador_id')->constrained('colaboradores')->onDelete('cascade');
        // clvae compuesta
        $table->primary(['obra_id', 'colaborador_id']);
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('colaborador_obra');
    }
};
