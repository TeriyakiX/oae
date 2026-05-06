<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DTOs\Agency\AgencyCreateDto;
use App\DTOs\Agency\AgencyListDto;
use App\DTOs\Agency\AgencyUpdateDto;
use App\Models\Agency;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final readonly class AgencyRepository
{
    public final function list(AgencyListDto $dto): Collection
    {
        $query = Agency::query()
            ->search($dto->search)
            ->when($dto->is_active !== null, fn($q) => $q->active($dto->is_active))
            ->when($dto->badge_type, fn($q) => $q->byBadge($dto->badge_type))
            ->withLogo();

        if ($dto->order_by === 'sort_order') {
            $query->orderBySortOrder($dto->order_direction);
        } else {
            $query->orderBy($dto->order_by, $dto->order_direction);
        }

        if ($dto->limit) {
            $query->limit($dto->limit);
        }

        if ($dto->offset) {
            $query->offset($dto->offset);
        }

        return $query->get();
    }

    public final function item(string $id): ?Agency
    {
        return Agency::query()
            ->withLogo()
            ->find($id);
    }

    public final function findBySlug(string $slug): ?Agency
    {
        return Agency::query()
            ->where(Agency::SLUG, $slug)
            ->active()
            ->withLogo()
            ->first();
    }

    public final function create(AgencyCreateDto $dto): Agency
    {
        return DB::transaction(function () use ($dto) {
            $agency = Agency::query()->create($dto->toDatabaseArray());

            if ($dto->logo) {
                $agency->addMedia($dto->logo)->toMediaCollection('logo');
            }

            return $agency;
        });
    }

    public final function update(Agency $agency, AgencyUpdateDto $dto): ?Agency
    {
        return DB::transaction(function () use ($agency, $dto) {
            $agency->update($dto->toDatabaseArray());

            if ($dto->logo) {
                $agency->clearMediaCollection('logo');
                $agency->addMedia($dto->logo)->toMediaCollection('logo');
            }

            if ($dto->remove_logo === true) {
                $agency->clearMediaCollection('logo');
            }

            return $agency->fresh(['media']);
        });
    }

    public final function delete(Agency $agency): ?bool
    {
        return DB::transaction(function () use ($agency) {
            $agency->clearMediaCollection('logo');
            return $agency->delete();
        });
    }
}
