<?php

namespace App\Enums;

enum ExamType: int
{
    case NONE = 1;
    case ORAL_WRITTEN = 2;
    case PRACTICAL_THEORY = 3;

    public function label(): string
    {
        return match ($this) {
            self::NONE => 'Written',
            self::ORAL_WRITTEN => 'Oral + Written',
            self::PRACTICAL_THEORY => 'Practical + Theory',
        };
    }

    public static function list(): array
    {
        return array_map(fn ($c) => [
            'id' => $c->value,
            'name' => $c->label(),
        ], self::cases());
    }
}
