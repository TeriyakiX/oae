<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lead\LeadCreateRequest;
use App\Http\Requests\Lead\LeadListRequest;
use App\Http\Requests\Lead\LeadUpdateRequest;
use App\Http\Resources\Lead\LeadFullResource;
use App\Http\Resources\Lead\LeadListResource;
use App\Services\Lead\LeadService;
use App\Traits\HandlesApiResponsesTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

final class LeadController extends Controller
{
    use HandlesApiResponsesTrait;

    public function __construct(
        private readonly LeadService $service,
    ) {}

    /**
     * POST /api/public/leads
     * Отправить заявку (публичный)
     */
    public final function store(LeadCreateRequest $request): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new LeadFullResource(
                $this->service->create($request->toDto())
            ),
            successMessage: 'responses.lead.create',
            successStatus: Response::HTTP_CREATED
        );
    }

    /**
     * GET /api/admin/leads
     * Список заявок для админки
     */
    public final function list(LeadListRequest $request): JsonResponse
    {
        return $this->executeAction(
            action: fn() => LeadListResource::collection(
                $this->service->list($request->toDto())
            ),
            successMessage: 'responses.lead.list'
        );
    }

    /**
     * GET /api/admin/leads/{id}
     * Получить заявку
     */
    public final function show(string $id): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new LeadFullResource(
                $this->service->item($id)
            ),
            successMessage: 'responses.lead.item'
        );
    }

    /**
     * PUT /api/admin/leads/{id}
     * Обновить заявку (статус)
     */
    public final function update(string $id, LeadUpdateRequest $request): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new LeadFullResource(
                $this->service->update($id, $request->toDto())
            ),
            successMessage: 'responses.lead.update'
        );
    }

    /**
     * DELETE /api/admin/leads/{id}
     * Удалить заявку
     */
    public final function destroy(string $id): JsonResponse
    {
        return $this->executeVoidAction(
            action: fn() => $this->service->delete($id),
            successMessage: 'responses.lead.delete'
        );
    }
}
