<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activaciones', function (Blueprint $table) {

            $table->id();

            $table->foreignId('licencia_id')
                ->constrained('licencias')
                ->cascadeOnDelete();

            $table->string('equipo_id');

            $table->string('hostname')
                ->nullable();

            $table->string('ip')
                ->nullable();

            $table->timestamp('ultima_conexion')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activaciones');
    }
};
