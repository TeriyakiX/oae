<?php

declare(strict_types=1);

namespace App\Enums\Lead;

enum LeadStatusEnum: string
{
    case NEW = 'new';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case REJECTED = 'rejected';

    public function getLabel(): string
    {
        return match ($this) {
            self::NEW => 'Новая',
            self::PROCESSING => 'В обработке',
            self::COMPLETED => 'Обработана',
            self::REJECTED => 'Отклонена',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::NEW => 'blue',
            self::PROCESSING => 'yellow',
            self::COMPLETED => 'green',
            self::REJECTED => 'red',
        };
    }
    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}
