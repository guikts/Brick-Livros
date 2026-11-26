<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livros', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('autor');
            $table->string('isbn', 20)->unique();
            $table->string('categoria')->default('Geral');
            $table->unsignedInteger('total_exemplares');
            $table->unsignedInteger('exemplares_disponiveis');
            $table->timestamps();
        });

        // Garante no banco que o estoque nunca fica incoerente (SQLite não aceita ADD CONSTRAINT)
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb', 'pgsql'], true)) {
            DB::statement(
                'ALTER TABLE livros ADD CONSTRAINT livros_estoque_check CHECK (exemplares_disponiveis <= total_exemplares)'
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('livros');
    }
};
