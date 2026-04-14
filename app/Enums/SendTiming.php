<?php

namespace App\Enums;

enum SendTiming: string
{
    case NOW   = 'now';
    case LATER = 'later';

     public function label(): string
    {
        return match ($this) {
            self::NOW      => 'NOW',
            self::LATER      => 'LATER',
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
