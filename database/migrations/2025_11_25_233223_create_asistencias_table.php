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
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('reunion_id')->constrained('reuniones')->onDelete('cascade');
            $table->enum('estado', ['presente', 'falta', 'licencia'])->default('falta');
            $table->timestamp('hora_marcado')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            // Índice único para evitar duplicados de asistencia por usuario-reunión
            $table->unique(['user_id', 'reunion_id']);
            
            // Índices para consultas frecuentes
            $table->index('reunion_id');
            $table->index('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
