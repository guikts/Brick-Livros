<?php

namespace Database\Seeders;

use App\Enums\PerfilUsuario;
use App\Models\User;
use Illuminate\Database\Seeder;

class BibliotecarioSeeder extends Seeder
{
    /**
     * php artisan db:seed --class=BibliotecarioSeeder
     * Como o cadastro público só cria leitores, o 1º bibliotecário nasce aqui.
     */
    public function run(): void
    {
        $nome = $this->command->ask('Nome do bibliotecário');
        $email = $this->command->ask('E-mail');
        $senha = $this->command->secret('Senha (mínimo 8 caracteres)');

        if (blank($nome) || blank($email) || strlen((string) $senha) < 8) {
            $this->command->error('Dados inválidos. Nada foi criado.');

            return;
        }

        $usuario = User::firstOrNew(['email' => $email]);
        $usuario->fill(['name' => $nome, 'password' => $senha]);
        $usuario->role = PerfilUsuario::Bibliotecario->value;
        $usuario->save();

        $this->command->info("Bibliotecário {$email} pronto.");
    }
}
