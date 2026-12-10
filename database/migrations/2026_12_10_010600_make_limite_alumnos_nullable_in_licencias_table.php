<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('licencias', function (Blueprint $table) {

            $table->integer('limite_alumnos')
                ->nullable()
                ->change();

        });
    }

    public function down(): void
    {
        Schema::table('licencias', function (Blueprint $table) {

            $table->integer('limite_alumnos')
                ->nullable(false)
                ->change();

        });
    }
};