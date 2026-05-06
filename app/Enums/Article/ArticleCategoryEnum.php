<?php

declare(strict_types=1);

namespace App\Enums\Article;

enum ArticleCategoryEnum: string
{
    case RECOMMENDATIONS = 'Рекомендации';
    case COMPARISON = 'Сравнение';
    case MARKET = 'Рынок';
    case INVESTORS = 'Инвесторам';
    case DISTRICTS = 'Районы';
    case RELOCATION = 'Переезд / Аренда';
    case NEW_BUILDINGS = 'Новостройки';

    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function getKeys(): array
    {
        return array_column(self::cases(), 'name');
    }
}
