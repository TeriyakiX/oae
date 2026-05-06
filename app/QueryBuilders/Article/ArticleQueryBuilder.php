<?php

declare(strict_types=1);

namespace App\QueryBuilders\Article;

use App\Models\Article;
use Illuminate\Database\Eloquent\Builder;

/**
 * @mixin Article
 */
final class ArticleQueryBuilder extends Builder
{
    public final function search(?string $search): self
    {
        if (empty($search)) {
            return $this;
        }

        $words = explode(' ', $search);

        return $this->where(function (self $builder) use ($words) {
            foreach ($words as $word) {
                $builder->where(Article::TITLE, 'LIKE', "%$word%")
                    ->orWhere(Article::CONTENT, 'LIKE', "%$word%");
            }
        });
    }

    public final function published(bool $isPublished = true): self
    {
        return $this->where(Article::IS_PUBLISHED, $isPublished);
    }

    public final function byCategory(?string $category): self
    {
        if (empty($category)) {
            return $this;
        }

        return $this->where(Article::CATEGORY, $category);
    }

    public final function byType(?string $type): self
    {
        if (empty($type)) {
            return $this;
        }

        return $this->where(Article::TYPE, $type);
    }

    public final function orderBySortOrder(string $direction = 'asc'): self
    {
        return $this->orderBy(Article::SORT_ORDER, $direction);
    }

    public final function orderByPublishedAt(string $direction = 'desc'): self
    {
        return $this->orderBy(Article::PUBLISHED_AT, $direction);
    }

    public final function withImage(): self
    {
        return $this->with(['media']);
    }
}
