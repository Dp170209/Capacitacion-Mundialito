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
        Schema::create('jornadas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('juego_id')->nullable()->constrained('juegos')->restrictOnDelete();
            $table->string('titulo', 150);
            $table->string('codigo', 20)->unique();
            $table->string('metodo_seleccion', 50); // VOTACION | SORTEO
            $table->string('estado', 50)->default('CONVOCATORIA'); // CONVOCATORIA | SELECCION | EN_CURSO | FINALIZADA
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jornadas');
    }
};
