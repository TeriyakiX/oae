<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DTOs\Admin\AdminCreateDto;
use App\DTOs\Admin\AdminListDto;
use App\DTOs\Admin\AdminUpdateDto;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final readonly class AdminRepository
{
    public final function list(AdminListDto $dto): Collection
    {
        $query = Admin::query()
            ->when($dto->search, fn($q) => $q->where(Admin::NAME, 'LIKE', "%{$dto->search}%")
                ->orWhere(Admin::EMAIL, 'LIKE', "%{$dto->search}%"))
            ->when($dto->role, fn($q) => $q->where(Admin::ROLE, $dto->role))
            ->orderBy($dto->order_by, $dto->order_direction);

        if ($dto->limit) {
            $query->limit($dto->limit);
        }

        if ($dto->offset) {
            $query->offset($dto->offset);
        }

        return $query->get();
    }

    public final function item(string $id): ?Admin
    {
        return Admin::query()->find($id);
    }

    public final function findByEmail(string $email): ?Admin
    {
        return Admin::query()->where(Admin::EMAIL, $email)->first();
    }

    public final function create(AdminCreateDto $dto): Admin
    {
        return DB::transaction(function () use ($dto) {
            return Admin::create([
                Admin::ID => Str::uuid(),
                ...$dto->toDatabaseArray(),
            ]);
        });
    }

    public final function update(Admin $admin, AdminUpdateDto $dto): bool
    {
        return DB::transaction(function () use ($admin, $dto) {
            return $admin->update($dto->toDatabaseArray());
        });
    }

    public final function delete(Admin $admin): ?bool
    {
        return $admin->delete();
    }
}
