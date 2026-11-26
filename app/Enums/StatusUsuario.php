<?php

namespace App\Enums;

enum StatusUsuario: string
{
    case Ativo = 'ativo';
    case EmAtraso = 'em_atraso';
    case Bloqueado = 'bloqueado';

    public function label(): string
    {
        return match ($this) {
            self::Ativo => 'Ativo',
            self::EmAtraso => 'Em atraso',
            self::Bloqueado => 'Bloqueado',
        };
    }
}
