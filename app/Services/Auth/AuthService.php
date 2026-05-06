<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\DTOs\Auth\LoginDto;
use App\Exceptions\Auth\AuthLoginFailedException;
use App\Exceptions\Auth\AuthLogoutFailedException;
use App\Exceptions\Auth\AuthRefreshFailedException;
use App\Exceptions\Auth\AuthUserNotFoundException;
use App\Models\Admin;
use App\Repositories\AdminRepository;
use Illuminate\Support\Facades\Auth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

final readonly class AuthService
{
    public function __construct(
        private AdminRepository $repository,
    ) {}

    /**
     * @throws AuthLoginFailedException
     */
    public function login(LoginDto $dto): array
    {
        $credentials = [
            'email' => $dto->email,
            'password' => $dto->password,
        ];

        if (!$token = Auth::guard('admin')->attempt($credentials)) {
            throw new AuthLoginFailedException();
        }

        $user = $this->me();

        if (!$user) {
            throw new AuthLoginFailedException();
        }

        return [
            'token' => $token,
            'user' => $user,
        ];
    }

    /**
     * @throws AuthUserNotFoundException
     */
    public function me(): Admin
    {
        $user = Auth::guard('admin')->user();

        if (!$user || !$user instanceof Admin) {
            throw new AuthUserNotFoundException();
        }

        return $user;
    }

    /**
     * @throws AuthLogoutFailedException
     */
    public function logout(): bool
    {
        try {
            Auth::guard('admin')->logout();
            return true;
        } catch (JWTException $e) {
            throw new AuthLogoutFailedException();
        }
    }

    /**
     * @throws AuthRefreshFailedException
     */
    public function refresh(): string
    {
        try {
            $token = Auth::guard('admin')->refresh();

            if (!$token) {
                throw new AuthRefreshFailedException();
            }

            return $token;
        } catch (JWTException $e) {
            throw new AuthRefreshFailedException();
        }
    }

    public function check(): bool
    {
        try {
            return Auth::guard('admin')->check();
        } catch (JWTException $e) {
            return false;
        }
    }

    public function id(): ?string
    {
        try {
            return Auth::guard('admin')->id();
        } catch (JWTException $e) {
            return null;
        }
    }
}
