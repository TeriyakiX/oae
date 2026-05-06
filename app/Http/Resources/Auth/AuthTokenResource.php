<?php

declare(strict_types=1);

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class AuthTokenResource extends JsonResource
{
    public function __construct(
        private readonly string $token,
        private readonly array $user = []
    ) {
        parent::__construct(null);
    }

    public function toArray(Request $request): array
    {
        return [
            'token' => $this->token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60,
            'user' => $this->user,
        ];
    }
}
