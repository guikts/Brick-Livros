<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprestimos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('livro_id')->constrained('livros')->restrictOnDelete();
            $table->date('data_emprestimo');
            $table->date('data_limite_devolucao');
            $table->date('data_devolucao')->nullable();
            $table->decimal('valor_multa', 8, 2)->default(0);
            $table->string('status_multa', 20)->default('sem_multa'); // sem_multa | pendente | paga
            $table->timestamps();

            $table->index('data_devolucao');
            $table->index(['user_id', 'data_devolucao']);
            $table->index(['livro_id', 'data_devolucao']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprestimos');
    }
};
