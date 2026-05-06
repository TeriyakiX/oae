<?php

declare(strict_types=1);

namespace App\DTOs\Lead;

final readonly class LeadListDto
{
    public function __construct(
        public ?string $search = null,
        public ?string $status = null,
        public ?bool $email_sent = null,
        public string $order_by = 'created_at',
        public string $order_direction = 'desc',
        public ?int $limit = null,
        public ?int $offset = null,
    ) {}
}
