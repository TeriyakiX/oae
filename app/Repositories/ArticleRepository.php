<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DTOs\Article\ArticleCreateDto;
use App\DTOs\Article\ArticleListDto;
use App\DTOs\Article\ArticleUpdateDto;
use App\Models\Article;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final readonly class ArticleRepository
{
    public final function list(ArticleListDto $dto): Collection
    {
        \Log::info('ArticleRepository list', [
            'search' => $dto->search,
            'is_published' => $dto->is_published,
            'category' => $dto->category,
            'type' => $dto->type,
        ]);

        $query = Article::query()
            ->search($dto->search)
            ->when($dto->is_published !== null, fn($q) => $q->published($dto->is_published))
            ->when($dto->category, fn($q) => $q->byCategory($dto->category))
            ->when($dto->type, fn($q) => $q->byType($dto->type));

        \Log::info('SQL: ' . $query->toSql());

        $result = $query->get();
        \Log::info('Count: ' . $result->count());

        return $result;
    }

    public final function item(string $id): ?Article
    {
        return Article::query()
            ->withImage()
            ->find($id);
    }

    public final function findBySlug(string $slug): ?Article
    {
        return Article::query()
            ->where(Article::SLUG, $slug)
            ->published()
            ->withImage()
            ->first();
    }

    public final function create(ArticleCreateDto $dto): Article
    {
        return DB::transaction(function () use ($dto) {
            $article = Article::query()->create($dto->toDatabaseArray());

            if ($dto->image) {
                $article->addMedia($dto->image)->toMediaCollection('image');
            }

            return $article;
        });
    }

    public final function update(Article $article, ArticleUpdateDto $dto): ?Article
    {
        return DB::transaction(function () use ($article, $dto) {
            $article->update($dto->toDatabaseArray());

            if ($dto->image) {
                $article->clearMediaCollection('image');
                $article->addMedia($dto->image)->toMediaCollection('image');
            }

            if ($dto->remove_image === true) {
                $article->clearMediaCollection('image');
            }

            return $article->fresh(['media']);
        });
    }

    public final function delete(Article $article): ?bool
    {
        return DB::transaction(function () use ($article) {
            $article->clearMediaCollection('image');
            return $article->delete();
        });
    }
}
