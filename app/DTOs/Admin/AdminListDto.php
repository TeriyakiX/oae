<?php

declare(strict_types=1);

namespace App\DTOs\Admin;

final readonly class AdminListDto
{
    public function __construct(
        public ?string $search = null,
        public ?string $role = null,
        public string $order_by = 'created_at',
        public string $order_direction = 'desc',
        public ?int $limit = null,
        public ?int $offset = null,
    ) {}
}
