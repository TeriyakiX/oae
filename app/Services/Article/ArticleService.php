<?php

declare(strict_types=1);

namespace App\Services\Article;

use App\DTOs\Article\ArticleCreateDto;
use App\DTOs\Article\ArticleListDto;
use App\DTOs\Article\ArticleUpdateDto;
use App\Exceptions\Article\ArticleCreateFailedException;
use App\Exceptions\Article\ArticleDeleteFailedException;
use App\Exceptions\Article\ArticleNotFoundException;
use App\Exceptions\Article\ArticleUpdateEmptyDataException;
use App\Exceptions\Article\ArticleUpdateFailedException;
use App\Models\Article;
use App\Repositories\ArticleRepository;
use App\Services\SlugService;
use App\Validators\ArticleValidator;
use Illuminate\Database\Eloquent\Collection;

final readonly class ArticleService
{
    public function __construct(
        private ArticleRepository $repository,
        private ArticleValidator $validator,
        private SlugService $slugService,
    ) {}

    public final function list(ArticleListDto $dto): Collection
    {
        return $this->repository->list($dto);
    }

    /**
     * @throws ArticleNotFoundException
     */
    public final function item(string $id): Article
    {
        $article = $this->repository->item($id);

        if (!$article) {
            throw new ArticleNotFoundException();
        }

        return $article;
    }

    /**
     * @throws ArticleCreateFailedException
     */
    public final function create(ArticleCreateDto $dto): Article
    {
        $slug = $this->slugService->generate(
            $dto->title,
            Article::class,
            Article::SLUG
        );

        $createDto = new ArticleCreateDto(
            title: $dto->title,
            slug: $slug,
            content: $dto->content,
            excerpt: $dto->excerpt,
            author: $dto->author,
            category: $dto->category,
            type: $dto->type,
            image: $dto->image,
            is_published: $dto->is_published,
            published_at: $dto->published_at,
            sort_order: $dto->sort_order,
            views: $dto->views,
        );

        $article = $this->repository->create($createDto);

        if (!$article) {
            throw new ArticleCreateFailedException();
        }

        return $article;
    }

    /**
     * @throws ArticleNotFoundException
     * @throws ArticleUpdateEmptyDataException
     * @throws ArticleUpdateFailedException
     */
    public final function update(string $id, ArticleUpdateDto $dto): Article
    {
        $article = $this->item($id);

        $this->validator->validateUpdateData($dto);

        if ($dto->slug) {
            $this->validator->validateSlugUnique($dto->slug, $id);
        }

        $updated = $this->repository->update($article, $dto);

        if (!$updated) {
            throw new ArticleUpdateFailedException();
        }

        return $updated;
    }

    /**
     * @throws ArticleNotFoundException
     * @throws ArticleDeleteFailedException
     */
    public final function delete(string $id): bool
    {
        $article = $this->item($id);

        $deleted = $this->repository->delete($article);

        if (!$deleted) {
            throw new ArticleDeleteFailedException();
        }

        return $deleted;
    }
}
