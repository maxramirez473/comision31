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
        Schema::create('evaluacion__alumnos', function (Blueprint $table) {
            $table->id();
            $table->integer('evaluacion_id');
            $table->integer('alumno_id');
            $table->integer('nota')->min(0)->max(10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluacion__alumnos');
    }
};
