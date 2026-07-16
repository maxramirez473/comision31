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
        Schema::create('entrega__grupos', function (Blueprint $table) {
            $table->id();
            $table->integer('entrega_id');
            $table->integer('grupo_id');
            $table->string('comentario', 255)->nullable();
            $table->string('archivo', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entrega__grupos');
    }
};
