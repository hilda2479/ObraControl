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
        Schema::create('costos', function (Blueprint $table) {
            $table->id();
            // relación
            $table->foreignId('obra_id')->constrained('obras')->onDelete('cascade');
            $table->string('descripcion');
            $table->string('categoria');
            $table->decimal('cantidad', 10, 2);
            $table->string('unidad');
            $table->decimal('precio_unitario', 10, 2);
            //metodo de calculo para precio total
            $table->decimal('monto_total', 12, 2);
            $table->date('fecha_gasto');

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
        Schema::dropIfExists('costos');
    }
};
