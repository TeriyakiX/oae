<?php

declare(strict_types=1);

namespace App\Enums\Article;

enum ArticleTypeEnum: string
{
    case KEY_ARTICLE = 'Ключевая статья';
    case DETAILED_ANALYSIS = 'Детальный разбор';
    case ANALYSIS = 'Анализ';
    case GUIDE = 'Гид';
    case MANUAL = 'Руководство';
    case REVIEW = 'Обзор ЖК';

    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function getKeys(): array
    {
        return array_column(self::cases(), 'name');
    }
}
