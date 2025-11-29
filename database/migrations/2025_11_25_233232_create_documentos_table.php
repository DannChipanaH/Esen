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
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->comment('Usuario que subió el documento');
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->string('ruta_archivo');
            $table->string('tipo_archivo')->comment('PDF, DOC, DOCX, etc.');
            $table->enum('categoria', ['curriculo', 'resolucion', 'otro'])->default('otro');
            $table->date('fecha_documento')->nullable();
            $table->string('nombre_archivo_original')->nullable();
            $table->unsignedBigInteger('tamaño_archivo')->nullable()->comment('Tamaño en bytes');
            $table->timestamps();

            // Índices para búsquedas y filtros
            $table->index('categoria');
            $table->index('fecha_documento');
            $table->index('user_id');
            $table->index('titulo'); // Índice para búsquedas por título
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
