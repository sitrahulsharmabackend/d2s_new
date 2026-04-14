<?php

namespace App\Enums;

enum RecipientType: string
{
    case ALL_STUDENTS        = 'all_students';
    case ALL_STUDENT_STAFF   = 'all_student_staff';
    case CLASS_WISE          = 'class_wise';
    case STUDENT             = 'student';
    case STAFF               = 'staff';
    case HOSTEL_STUDENT      = 'hostel_student';
    case TRANSPORT_STUDENT   = 'transport_student';

    public function label(): string
    {
        return match ($this) {
            self::ALL_STUDENTS      => 'All Students',
            self::ALL_STUDENT_STAFF => 'All Student & Staff',
            self::CLASS_WISE        => 'Class Wise',
            self::STUDENT           => 'Selected Students',
            self::STAFF             => 'Selected Staff',
            self::HOSTEL_STUDENT    => 'Hostel Students',
            self::TRANSPORT_STUDENT => 'Transport Students',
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
