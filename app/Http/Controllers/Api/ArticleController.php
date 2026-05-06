<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Article\ArticleCreateRequest;
use App\Http\Requests\Article\ArticleListRequest;
use App\Http\Requests\Article\ArticleUpdateRequest;
use App\Http\Resources\Article\ArticleFullResource;
use App\Http\Resources\Article\ArticleListResource;
use App\Models\Article;
use App\Services\Article\ArticleService;
use App\Traits\HandlesApiResponsesTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

final class ArticleController extends Controller
{
    use HandlesApiResponsesTrait;

    public function __construct(
        private readonly ArticleService $service,
    ) {}

    /**
     * GET /api/admin/articles
     * Список статей для админки
     */
    public final function list(ArticleListRequest $request): JsonResponse
    {
        return $this->executeAction(
            action: fn() => ArticleListResource::collection(
                $this->service->list($request->toDto())
            ),
            successMessage: 'responses.article.list'
        );
    }

    /**
     * POST /api/admin/articles
     * Создать статью
     */
    public final function create(ArticleCreateRequest $request): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new ArticleFullResource(
                $this->service->create($request->toDto())
            ),
            successMessage: 'responses.article.create',
            successStatus: Response::HTTP_CREATED
        );
    }

    /**
     * GET /api/admin/articles/{id}
     * Получить статью (админка)
     */
    public final function item(string $id): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new ArticleFullResource(
                $this->service->item($id)
            ),
            successMessage: 'responses.article.item'
        );
    }

    /**
     * PUT /api/admin/articles/{id}
     * Обновить статью
     */
    public final function update(string $id, ArticleUpdateRequest $request): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new ArticleFullResource(
                $this->service->update($id, $request->toDto())
            ),
            successMessage: 'responses.article.update'
        );
    }

    /**
     * DELETE /api/admin/articles/{id}
     * Удалить статью
     */
    public final function delete(string $id): JsonResponse
    {
        return $this->executeVoidAction(
            action: fn() => $this->service->delete($id),
            successMessage: 'responses.article.delete'
        );
    }
}
