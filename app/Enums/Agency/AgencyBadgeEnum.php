<?php

declare(strict_types=1);

namespace App\Enums\Agency;

enum AgencyBadgeEnum: string
{
    case GOOD = 'good';
    case GOLD_PICK = 'gold-pick';
    case NOTE = 'note';

    public final function getLabel(): string
    {
        return match ($this) {
            self::GOOD => 'Надёжный выбор',
            self::GOLD_PICK => '★ Выбор редакции 2026',
            self::NOTE => 'На заметку',
        };
    }

    public final function getClass(): string
    {
        return match ($this) {
            self::GOOD => 'good',
            self::GOLD_PICK => 'gold-pick',
            self::NOTE => 'note',
        };
    }
}
