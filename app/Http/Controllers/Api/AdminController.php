<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminCreateRequest;
use App\Http\Requests\Admin\AdminListRequest;
use App\Http\Requests\Admin\AdminUpdateRequest;
use App\Http\Resources\Admin\AdminFullResource;
use App\Http\Resources\Admin\AdminListResource;
use App\Services\Admin\AdminService;
use App\Traits\HandlesApiResponsesTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

final class AdminController extends Controller
{
    use HandlesApiResponsesTrait;

    public function __construct(
        private readonly AdminService $service,
    ) {}

    public function list(AdminListRequest $request): JsonResponse
    {
        return $this->executeAction(
            action: fn() => AdminListResource::collection(
                $this->service->list($request->toDto())
            ),
            successMessage: 'responses.admin.list'
        );
    }

    public function store(AdminCreateRequest $request): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new AdminFullResource(
                $this->service->create($request->toDto())
            ),
            successMessage: 'responses.admin.create',
            successStatus: Response::HTTP_CREATED
        );
    }

    public function show(string $id): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new AdminFullResource(
                $this->service->item($id)
            ),
            successMessage: 'responses.admin.item'
        );
    }

    public function update(string $id, AdminUpdateRequest $request): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new AdminFullResource(
                $this->service->update($id, $request->toDto())
            ),
            successMessage: 'responses.admin.update'
        );
    }

    public function destroy(string $id): JsonResponse
    {
        return $this->executeVoidAction(
            action: fn() => $this->service->delete($id),
            successMessage: 'responses.admin.delete'
        );
    }
}
