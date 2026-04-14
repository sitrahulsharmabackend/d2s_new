<?php

namespace App\Enums;

enum SendMode: string
{
    case TEST = 'test';
    case SEND = 'send';

    public function label(): string
    {
        return match ($this) {
            self::TEST => 'TEST',
            self::SEND => 'SEND',
        };
    }

    public static function list(): array
    {
        return array_map(fn($c) => [
            'id' => $c->value,
            'name' => $c->label()
        ], self::cases());
    }
}
