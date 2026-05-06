<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Admin
 */
final class AdminFullResource extends JsonResource
{
    public final function toArray(Request $request): array
    {
        return [
            Admin::ID => $this->id,
            Admin::NAME => $this->name,
            Admin::EMAIL => $this->email,
            Admin::ROLE => $this->role,
            Admin::CREATED_AT => $this->created_at?->toISOString(),
            Admin::UPDATED_AT => $this->updated_at?->toISOString(),
        ];
    }
}
