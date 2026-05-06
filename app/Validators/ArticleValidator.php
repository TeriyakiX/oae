<?php

declare(strict_types=1);

namespace App\Validators;

use App\DTOs\Article\ArticleUpdateDto;
use App\Exceptions\Article\ArticleSlugExistsException;
use App\Exceptions\Article\ArticleUpdateEmptyDataException;
use App\Models\Article;

final readonly class ArticleValidator
{
    public final function validateUpdateData(ArticleUpdateDto $dto): void
    {
        $data = $dto->toDatabaseArray();

        if (empty($data) && !$dto->image && $dto->remove_image !== true) {
            throw new ArticleUpdateEmptyDataException();
        }
    }

    public final function validateSlugUnique(string $slug, ?string $excludeId = null): void
    {
        $query = Article::query()->where(Article::SLUG, $slug);

        if ($excludeId) {
            $query->where(Article::ID, '!=', $excludeId);
        }

        if ($query->exists()) {
            throw new ArticleSlugExistsException();
        }
    }
}
