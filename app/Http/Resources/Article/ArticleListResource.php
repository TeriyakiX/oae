<?php

declare(strict_types=1);

namespace App\Http\Resources\Article;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Article
 */
final class ArticleListResource extends JsonResource
{
    public final function toArray(Request $request): array
    {
        return [
            Article::ID => $this->id,
            Article::TITLE => $this->title,
            Article::SLUG => $this->slug,
            Article::EXCERPT => $this->excerpt,
            Article::CATEGORY => $this->category,
            Article::TYPE => $this->type,
            Article::IS_PUBLISHED => $this->is_published,
            Article::PUBLISHED_AT => $this->published_at?->toISOString(),
            Article::VIEWS => $this->views,
            Article::SORT_ORDER => $this->sort_order,
            'image_url' => $this->getFirstMediaUrl('image', 'thumb'),
            Article::CREATED_AT => $this->created_at?->toISOString(),
            Article::UPDATED_AT => $this->updated_at?->toISOString(),
        ];
    }
}
