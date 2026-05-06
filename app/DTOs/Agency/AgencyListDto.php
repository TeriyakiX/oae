<?php

declare(strict_types=1);

namespace App\DTOs\Agency;

final readonly class AgencyListDto
{
    public function __construct(
        public ?string $search = null,
        public ?bool $is_active = null,
        public ?string $badge_type = null,
        public string $order_by = 'sort_order',
        public string $order_direction = 'asc',
        public ?int $limit = null,
        public ?int $offset = null,
    ) {}
}
