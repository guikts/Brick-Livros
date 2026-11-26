<?php

namespace Tests\Feature;

use App\Models\Livro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SegurancaTest extends TestCase
{
    use RefreshDatabase;

    private function livro(): Livro
    {
        return Livro::create([
            'titulo' => 'Dom Casmurro',
            'autor' => 'Machado de Assis',
            'isbn' => '9788500000001',
            'categoria' => 'Romance',
            'total_exemplares' => 3,
            'exemplares_disponiveis' => 3,
        ]);
    }

    public function test_cadastro_publico_ignora_role_enviado(): void
    {
        $this->post('/cadastrar', [
            'name' => 'Intruso',
            'email' => 'intruso@teste.com',
            'password' => 'senha12345',
            'role' => 'bibliotecario',
        ])->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'email' => 'intruso@teste.com',
            'role' => 'cliente',
        ]);
    }

    public function test_cadastro_rejeita_senha_curta_e_email_duplicado(): void
    {
        User::factory()->create(['email' => 'a@teste.com']);

        $this->post('/cadastrar', ['name' => 'X', 'email' => 'a@teste.com', 'password' => '123'])
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_visitante_e_redirecionado_para_login(): void
    {
        $this->get('/livros')->assertRedirect('/login');
    }

    public function test_cliente_nao_pode_excluir_livro(): void
    {
        $livro = $this->livro();
        $cliente = User::factory()->create(['role' => 'cliente']);

        $this->actingAs($cliente)->delete("/livros/{$livro->id}")->assertForbidden();

        $this->assertDatabaseHas('livros', ['id' => $livro->id]);
    }

    public function test_cliente_nao_pode_emprestar_nem_ver_leitores(): void
    {
        $cliente = User::factory()->create(['role' => 'cliente']);

        $this->actingAs($cliente)->post('/emprestimos', [])->assertForbidden();
        $this->actingAs($cliente)->get('/leitores')->assertForbidden();
    }

    public function test_cliente_pode_ver_catalogo(): void
    {
        $cliente = User::factory()->create(['role' => 'cliente']);

        $this->actingAs($cliente)->get('/livros')->assertOk();
    }

    public function test_bibliotecario_pode_excluir_livro(): void
    {
        $livro = $this->livro();
        $bibliotecario = User::factory()->create(['role' => 'bibliotecario']);

        $this->actingAs($bibliotecario)->delete("/livros/{$livro->id}")->assertRedirect();

        $this->assertDatabaseMissing('livros', ['id' => $livro->id]);
    }

    public function test_usuario_bloqueado_nao_consegue_logar(): void
    {
        User::factory()->create(['email' => 'b@teste.com', 'status' => 'bloqueado']);

        $this->post('/login', ['email' => 'b@teste.com', 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_valido_redireciona_para_dashboard(): void
    {
        User::factory()->create(['email' => 'ok@teste.com']);

        $this->post('/login', ['email' => 'ok@teste.com', 'password' => 'password'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }

    public function test_logout_exige_post(): void
    {
        $usuario = User::factory()->create();

        $this->actingAs($usuario)->get('/sair')->assertStatus(405);
        $this->assertAuthenticated();

        $this->post('/sair')->assertRedirect('/login');
        $this->assertGuest();
    }
}
