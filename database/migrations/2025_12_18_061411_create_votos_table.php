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
        Schema::create('votos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('votacion_id')->constrained('votaciones')->onDelete('cascade');
            $table->foreignId('opcion_id')->constrained('opciones')->onDelete('cascade');
            $table->timestamps();
            
            // RF06: Prevenir doble voto
            $table->unique(['user_id', 'votacion_id']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votos');
    }
};
