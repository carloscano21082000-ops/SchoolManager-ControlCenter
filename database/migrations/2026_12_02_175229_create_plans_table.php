<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sistema_id')
                ->constrained('sistemas')
                ->cascadeOnDelete();

            $table->string('nombre');

            $table->string('tipo');

            $table->integer('limite')->default(0);

            $table->decimal('precio_1_mes', 10, 2)->default(0);

            $table->decimal('precio_3_meses', 10, 2)->default(0);

            $table->decimal('precio_6_meses', 10, 2)->default(0);

            $table->decimal('precio_12_meses', 10, 2)->default(0);

            $table->boolean('activo')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
