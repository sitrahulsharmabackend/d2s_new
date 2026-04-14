<?php

namespace App\Enums;

enum SubjectType: int
{
    case COMPULSARY = 1;
    case OPTIONAL = 2;

    public function label(): string
    {
        return match ($this) {
            self::COMPULSARY => 'COMPULSARY',
            self::OPTIONAL => 'OPTIONAL',
        };
    }

    public static function list(): array
    {
        return array_map(fn ($c) => [
            'id' => $c->value,
            'name' => $c->label(),
        ], self::cases());
    }

     public static function nameById(int $id): string
    {
        return self::tryFrom($id)?->label() ?? '';
    }
}
