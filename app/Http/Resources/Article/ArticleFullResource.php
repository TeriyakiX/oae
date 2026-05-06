<?php

declare(strict_types=1);

namespace App\Http\Resources\Article;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Article
 */
final class ArticleFullResource extends JsonResource
{
    public final function toArray(Request $request): array
    {
        return [
            Article::ID => $this->id,
            Article::TITLE => $this->title,
            Article::SLUG => $this->slug,
            Article::CONTENT => $this->content,
            Article::EXCERPT => $this->excerpt,
            Article::AUTHOR => $this->author,
            Article::CATEGORY => $this->category,
            Article::TYPE => $this->type,
            Article::IS_PUBLISHED => $this->is_published,
            Article::PUBLISHED_AT => $this->published_at?->toISOString(),
            Article::VIEWS => $this->views,
            Article::SORT_ORDER => $this->sort_order,
            'image' => [
                'url' => $this->getFirstMediaUrl('image'),
                'thumb' => $this->getFirstMediaUrl('image', 'thumb'),
                'medium' => $this->getFirstMediaUrl('image', 'medium'),
                'has_image' => $this->hasMedia('image'),
            ],
            Article::CREATED_AT => $this->created_at?->toISOString(),
            Article::UPDATED_AT => $this->updated_at?->toISOString(),
        ];
    }
}
