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
        Schema::create('escuelas', function (Blueprint $table) {
            $table->id();

            $table->string('nombre');
            $table->string('director')->nullable();
            $table->string('telefono')->nullable();
            $table->string('correo')->nullable();

            $table->string('ciudad')->nullable();
            $table->string('estado')->nullable();

            $table->text('direccion')->nullable();

            $table->enum('estatus', [
                'activa',
                'suspendida',
                'vencida'
            ])->default('activa');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escuelas');
    }
};
