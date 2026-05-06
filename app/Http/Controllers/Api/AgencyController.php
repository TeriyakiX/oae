<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Agency\AgencyCreateRequest;
use App\Http\Requests\Agency\AgencyListRequest;
use App\Http\Requests\Agency\AgencyUpdateRequest;
use App\Http\Resources\Agency\AgencyFullResource;
use App\Http\Resources\Agency\AgencyListResource;
use App\Models\Agency;
use App\Services\Agency\AgencyService;
use App\Traits\HandlesApiResponsesTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

final class AgencyController extends Controller
{
    use HandlesApiResponsesTrait;

    public function __construct(
        private readonly AgencyService $service,
    ) {}

    public final function list(AgencyListRequest $request): JsonResponse
    {
        return $this->executeAction(
            action: fn() => AgencyListResource::collection(
                $this->service->list($request->toDto())
            ),
            successMessage: 'responses.agency.list'
        );
    }

    public final function create(AgencyCreateRequest $request): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new AgencyFullResource(
                $this->service->create($request->toDto())
            ),
            successMessage: 'responses.agency.create',
            successStatus: Response::HTTP_CREATED
        );
    }

    public final function item(string $id): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new AgencyFullResource(
                $this->service->item($id)
            ),
            successMessage: 'responses.agency.item'
        );
    }

    public final function update(string $id, AgencyUpdateRequest $request): JsonResponse
    {
        \Log::info('1. Controller update started', ['id' => $id]);

        return $this->executeAction(
            action: fn() => new AgencyFullResource(
                $this->service->update($id, $request->toDto())
            ),
            successMessage: 'responses.agency.update'
        );
    }

    public final function delete(string $id): JsonResponse
    {
        return $this->executeVoidAction(
            action: fn() => $this->service->delete($id),
            successMessage: 'responses.agency.delete'
        );
    }
}
