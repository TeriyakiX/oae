<?php

declare(strict_types=1);

namespace App\DTOs\Article;

use App\Models\Article;
use Illuminate\Http\UploadedFile;

final readonly class ArticleUpdateDto
{
    public function __construct(
        public ?string $title = null,
        public ?string $slug = null,
        public ?string $content = null,
        public ?string $excerpt = null,
        public ?string $author = null,
        public ?string $category = null,
        public ?string $type = null,
        public ?UploadedFile $image = null,
        public ?bool $remove_image = null,
        public ?bool $is_published = null,
        public ?string $published_at = null,
        public ?int $sort_order = null,
        public ?int $views = null,
    ) {}

    public final function toDatabaseArray(): array
    {
        $data = [];

        if ($this->title !== null) $data[Article::TITLE] = $this->title;
        if ($this->slug !== null) $data[Article::SLUG] = $this->slug;
        if ($this->content !== null) $data[Article::CONTENT] = $this->content;
        if ($this->excerpt !== null) $data[Article::EXCERPT] = $this->excerpt;
        if ($this->author !== null) $data[Article::AUTHOR] = $this->author;
        if ($this->category !== null) $data[Article::CATEGORY] = $this->category;
        if ($this->type !== null) $data[Article::TYPE] = $this->type;
        if ($this->is_published !== null) $data[Article::IS_PUBLISHED] = $this->is_published;
        if ($this->published_at !== null) $data[Article::PUBLISHED_AT] = $this->published_at;
        if ($this->sort_order !== null) $data[Article::SORT_ORDER] = $this->sort_order;
        if ($this->views !== null) $data[Article::VIEWS] = $this->views;

        return $data;
    }
}
