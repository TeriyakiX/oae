<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\AuthTokenResource;
use App\Http\Resources\Auth\AuthUserResource;
use App\Services\Auth\AuthService;
use App\Traits\HandlesApiResponsesTrait;
use Illuminate\Http\JsonResponse;

final class AuthController extends Controller
{
    use HandlesApiResponsesTrait;

    public function __construct(
        private readonly AuthService $service,
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new AuthTokenResource(
                token: $this->service->login($request->toDto())['token'],
                user: $this->service->me()->toArray()
            ),
            successMessage: 'responses.auth.login_success'
        );
    }

    public function me(): JsonResponse
    {
        return $this->executeAction(
            action: fn() => new AuthUserResource(
                $this->service->me()
            ),
            successMessage: 'responses.auth.user_found'
        );
    }

    public function logout(): JsonResponse
    {
        return $this->executeVoidAction(
            action: fn() => $this->service->logout(),
            successMessage: 'responses.auth.logout_success'
        );
    }

    public function refresh(): JsonResponse
    {
        return $this->executeAction(
            action: fn() => [
                'token' => $this->service->refresh(),
                'token_type' => 'bearer',
                'expires_in' => config('jwt.ttl') * 60,
            ],
            successMessage: 'responses.auth.refresh_success'
        );
    }
}
