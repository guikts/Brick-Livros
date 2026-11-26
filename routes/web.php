<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmprestimoController;
use App\Http\Controllers\LeitorController;
use App\Http\Controllers\LivroController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// Visitantes
Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'logar'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');

    Route::view('/cadastrar', 'cadastro')->name('cadastro');
    Route::post('/cadastrar', [AuthController::class, 'registrar'])
        ->middleware('throttle:10,1')
        ->name('cadastro.store');
});

// Qualquer usuário logado (leitor ou bibliotecário)
Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/sair', [AuthController::class, 'sair'])->name('logout');

    Route::get('/livros', [LivroController::class, 'listarLivros'])->name('livros.index');

    // Somente bibliotecário
    Route::middleware('role:bibliotecario')->group(function () {
        // Livros
        Route::post('/livros', [LivroController::class, 'cadastrarLivro'])->name('livros.store');
        Route::get('/livros/{id}/editar', [LivroController::class, 'editarLivro'])->name('livros.edit');
        Route::put('/livros/{id}', [LivroController::class, 'atualizarLivro'])->name('livros.update');
        Route::delete('/livros/{id}', [LivroController::class, 'excluirLivro'])->name('livros.destroy');

        // Leitores
        Route::get('/leitores', [LeitorController::class, 'listarLeitores'])->name('leitores.index');
        Route::get('/leitores/{id}/editar', [LeitorController::class, 'editarLeitor'])->name('leitores.edit');
        Route::put('/leitores/{id}', [LeitorController::class, 'atualizarLeitor'])->name('leitores.update');
        Route::delete('/leitores/{id}', [LeitorController::class, 'excluirLeitor'])->name('leitores.destroy');

        // Empréstimos e relatório
        Route::post('/emprestimos', [EmprestimoController::class, 'emprestar'])->name('emprestimos.store');
        Route::post('/emprestimos/{id}/devolucao', [EmprestimoController::class, 'devolver'])->name('emprestimos.devolver');
        Route::post('/emprestimos/renovar/{id}', [EmprestimoController::class, 'renovar'])->name('emprestimos.renovar');
        Route::get('/relatorio/emprestimos', [EmprestimoController::class, 'gerarRelatorioPdf'])->name('relatorio.emprestimos');
    });
});
