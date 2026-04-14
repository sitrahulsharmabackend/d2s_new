<?php

namespace App\Enums;

enum ExamAllType: int
{
    case NONE = 1;
    case ORAL = 2;
    case WRITTEN = 3;
    case PRACTICAL = 4;
    case THEORY = 5;

    public function label(): string
    {
        return match ($this) {
            self::NONE => 'None',
            self::ORAL => 'Oral',
            self::WRITTEN => 'Written',
            self::PRACTICAL => 'Practical',
            self::THEORY => 'Theory',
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
