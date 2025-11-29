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
        Schema::create('actas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reunion_id')->unique()->constrained('reuniones')->onDelete('cascade');
            $table->string('codigo_acta')->unique();
            $table->longText('contenido')->nullable();
            $table->string('ruta_archivo')->nullable()->comment('Ruta al archivo PDF/Word si se sube en lugar de editar');
            $table->enum('estado_acta', ['borrador', 'aprobada'])->default('borrador');
            $table->timestamp('fecha_aprobacion')->nullable();
            $table->foreignId('aprobada_por')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            // Índices para búsquedas
            $table->index('codigo_acta');
            $table->index('estado_acta');
            $table->index('fecha_aprobacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actas');
    }
};
