<?php

namespace App\Models;

use App\Enums\PerfilUsuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * "role" NÃO é preenchível em massa: perfil nunca vem de formulário.
     * Defina-o explicitamente no código (ex.: $user->role = ...).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'cpf_matricula',
        'telefone',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function temPerfil(string ...$perfis): bool
    {
        return in_array($this->role, $perfis, true);
    }

    public function ehBibliotecario(): bool
    {
        return $this->role === PerfilUsuario::Bibliotecario->value;
    }
}
