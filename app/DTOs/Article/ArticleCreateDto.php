<?php

declare(strict_types=1);

namespace App\DTOs\Article;

use App\Models\Article;
use Illuminate\Http\UploadedFile;

final readonly class ArticleCreateDto
{
    public function __construct(
        public string $title,
        public string $slug,
        public string $content,
        public ?string $excerpt = null,
        public ?string $author = null,
        public ?string $category = null,
        public ?string $type = null,
        public ?UploadedFile $image = null,
        public bool $is_published = false,
        public ?string $published_at = null,
        public int $sort_order = 0,
        public int $views = 0,
    ) {}

    public final function toDatabaseArray(): array
    {
        return [
            Article::TITLE => $this->title,
            Article::SLUG => $this->slug,
            Article::CONTENT => $this->content,
            Article::EXCERPT => $this->excerpt,
            Article::AUTHOR => $this->author,
            Article::CATEGORY => $this->category,
            Article::TYPE => $this->type,
            Article::IS_PUBLISHED => $this->is_published,
            Article::PUBLISHED_AT => $this->published_at,
            Article::SORT_ORDER => $this->sort_order,
            Article::VIEWS => $this->views,
        ];
    }
}
