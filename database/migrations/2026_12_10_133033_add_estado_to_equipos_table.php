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
    Schema::create('bola_billars', function (Blueprint $table) {
        $table->id();
        $table->foreignId('jornada_id')->constrained('jornadas')->cascadeOnDelete();
        $table->foreignId('equipo_id')->constrained('equipos')->cascadeOnDelete();
        $table->unsignedInteger('numero_bola'); 
        $table->enum('estado', ['EN_MESA', 'PERDIDA'])->default('EN_MESA');
        $table->foreignId('registrado_por_participante_id')->nullable()->constrained('participantes')->nullOnDelete();
        $table->foreignId('corregido_por_user_id')->nullable()->constrained('users')->nullOnDelete();
        $table->string('motivo_correccion')->nullable();
        $table->timestamps();

        $table->unique(['jornada_id', 'numero_bola']); // Garantiza que ninguna bola pertenezca a dos equipos
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            //
        });
    }
};
