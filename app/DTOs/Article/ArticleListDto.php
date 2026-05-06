<?php

declare(strict_types=1);

namespace App\DTOs\Article;

final readonly class ArticleListDto
{
    public function __construct(
        public ?string $search = null,
        public ?bool $is_published = null,
        public ?string $category = null,
        public ?string $type = null,
        public string $order_by = 'sort_order',
        public string $order_direction = 'asc',
        public ?int $limit = null,
        public ?int $offset = null,
    ) {}
}
