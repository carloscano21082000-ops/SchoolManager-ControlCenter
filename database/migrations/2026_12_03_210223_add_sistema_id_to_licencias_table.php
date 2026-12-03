<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('licencias', function (Blueprint $table) {

            $table->foreignId('sistema_id')
                ->nullable()
                ->after('escuela_id')
                ->constrained('sistemas')
                ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('licencias', function (Blueprint $table) {

            $table->dropConstrainedForeignId('sistema_id');

        });
    }
};
