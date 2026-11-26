<?php

namespace App\Enums;

enum PerfilUsuario: string
{
    case Cliente = 'cliente';
    case Bibliotecario = 'bibliotecario';

    public function label(): string
    {
        return match ($this) {
            self::Cliente => 'Leitor',
            self::Bibliotecario => 'Bibliotecário',
        };
    }
}
