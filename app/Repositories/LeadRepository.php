<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DTOs\Lead\LeadCreateDto;
use App\DTOs\Lead\LeadListDto;
use App\DTOs\Lead\LeadUpdateDto;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final readonly class LeadRepository
{
    public final function list(LeadListDto $dto): Collection
    {
        $query = Lead::query()
            ->search($dto->search)
            ->when($dto->status, fn($q) => $q->byStatus($dto->status))
            ->when($dto->email_sent !== null, fn($q) => $q->where(Lead::EMAIL_SENT, $dto->email_sent))
            ->orderBy($dto->order_by, $dto->order_direction);

        if ($dto->limit) {
            $query->limit($dto->limit);
        }

        if ($dto->offset) {
            $query->offset($dto->offset);
        }

        return $query->get();
    }

    public final function item(string $id): ?Lead
    {
        return Lead::query()->find($id);
    }

    public final function create(LeadCreateDto $dto): Lead
    {
        return DB::transaction(function () use ($dto) {
            return Lead::query()->create($dto->toDatabaseArray());
        });
    }

    public final function update(Lead $lead, LeadUpdateDto $dto): bool
    {
        return DB::transaction(function () use ($lead, $dto) {
            return $lead->update($dto->toDatabaseArray());
        });
    }

    public final function delete(Lead $lead): ?bool
    {
        return $lead->delete();
    }
}
