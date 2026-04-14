<?php

namespace App\Enums;

enum SendVia: string
{
    case APP       = 'APP';
    case SMS       = 'SMS';
    case WHATSAPP  = 'WHATSAPP';
    case APP_SMS   = 'APP_SMS';
    case APP_WA    = 'APP_WA';
    case ALL       = 'ALL';

    public function label(): string
    {
        return match ($this) {
            self::APP      => 'App Notification',
            self::SMS      => 'SMS',
            self::WHATSAPP => 'WhatsApp',
            self::APP_SMS  => 'App + SMS',
            self::APP_WA   => 'App + WhatsApp',
            self::ALL      => 'App + SMS + WhatsApp',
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
