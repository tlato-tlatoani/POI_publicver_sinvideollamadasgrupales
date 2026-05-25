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
        Schema::create('posts', function (Blueprint $table) {
        $table->id();

        // Usuario que creó la publicación
        $table->foreignId('user_id')
        ->constrained('users')
        ->cascadeOnDelete();

        // Información principal
        $table->string('title', 100);
        $table->text('description');

        // Horario de disponibilidad
        $table->time('available_from')->nullable();
        $table->time('available_to')->nullable();

        // Días que abre, ejemplo: ["lunes", "martes", "viernes"]
        $table->json('opening_days')->nullable();

        // Para activar/desactivar publicación si quieres ocultarla sin eliminarla
        $table->boolean('is_active')->default(true);

        $table->timestamps();

        // Para poder "eliminar" sin borrar completamente
        $table->softDeletes();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
