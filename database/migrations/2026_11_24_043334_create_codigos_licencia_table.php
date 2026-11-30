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
        Schema::create('codigos_licencia', function (Blueprint $table) {

            $table->id();

            $table->string('codigo')->unique();

            $table->integer('dias')->default(30);

            $table->integer('limite_alumnos')->default(100);

            $table->integer('duracion_meses')->default(1);

            $table->boolean('usado')->default(false);

            $table->dateTime('fecha_uso')->nullable();

            $table->string('usuario_uso')->nullable();

            $table->string('cliente')->nullable();

            $table->string('telefono')->nullable();

            $table->date('fecha_venta')->nullable();

            $table->decimal('precio', 10, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('codigos_licencia');
    }
};