<?php

declare(strict_types=1);

namespace App\Enums\Setting;

enum SettingGroupEnum: string
{
    case GENERAL = 'general';
    case HERO = 'hero';
    case STATS = 'stats';
    case CONTACTS = 'contacts';
    case SEO = 'seo';
    case EMAIL = 'email';

    public function getLabel(): string
    {
        return match ($this) {
            self::GENERAL => 'Основные',
            self::HERO => 'Hero-блок',
            self::STATS => 'Статистика',
            self::CONTACTS => 'Контакты',
            self::SEO => 'SEO',
            self::EMAIL => 'Email уведомления',
        };
    }
}
