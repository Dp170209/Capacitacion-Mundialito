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
    Schema::create('partido_canchitas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('jornada_id')->constrained('jornadas')->cascadeOnDelete();
        $table->foreignId('equipo_local_id')->constrained('equipos')->cascadeOnDelete();
        $table->foreignId('equipo_visitante_id')->constrained('equipos')->cascadeOnDelete();
        $table->foreignId('ganador_equipo_id')->nullable()->constrained('equipos')->nullOnDelete();
        $table->boolean('es_desempate')->default(false);
        $table->enum('estado', ['PENDIENTE', 'FINALIZADO'])->default('PENDIENTE');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partido_canchitas');
    }
};
