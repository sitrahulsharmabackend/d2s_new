<?php

namespace App\Enums;

enum ResultType: int
{
    case None = 1;
    case Absent = 2;
    case MedicalLeave = 3;

    public function label(): string
    {
        return match($this) {
            self::None => 'None',
            self::Absent => 'Absent',
            self::MedicalLeave => 'Medical Leave',
        };
    }

    public static function list(): array
    {
        return array_map(fn($c) => [
            'id' => $c->value,
            'name' => $c->label()
        ], self::cases());
    }

     public static function nameById(int $id): string
    {
        return self::tryFrom($id)?->label() ?? '';
    }
}
