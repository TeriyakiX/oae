<?php

declare(strict_types=1);

namespace App\Services\Lead;

use App\DTOs\Lead\LeadCreateDto;
use App\DTOs\Lead\LeadListDto;
use App\DTOs\Lead\LeadUpdateDto;
use App\Exceptions\Lead\LeadCreateFailedException;
use App\Exceptions\Lead\LeadDeleteFailedException;
use App\Exceptions\Lead\LeadNotFoundException;
use App\Exceptions\Lead\LeadUpdateFailedException;
use App\Models\Lead;
use App\Repositories\LeadRepository;
use App\Services\Mail\LeadMailService;
use Illuminate\Database\Eloquent\Collection;

final readonly class LeadService
{
    public function __construct(
        private LeadRepository $repository,
        private LeadMailService $mailService,
    ) {}

    public final function list(LeadListDto $dto): Collection
    {
        return $this->repository->list($dto);
    }

    /**
     * @throws LeadNotFoundException
     */
    public final function item(string $id): Lead
    {
        $lead = $this->repository->item($id);

        if (!$lead) {
            throw new LeadNotFoundException();
        }

        return $lead;
    }

    /**
     * @throws LeadCreateFailedException
     */
    public final function create(LeadCreateDto $dto): Lead
    {
        $lead = $this->repository->create($dto);

        if (!$lead) {
            throw new LeadCreateFailedException();
        }

        // Отправка email
        $this->mailService->sendNewLeadNotification($lead);

        return $lead;
    }

    /**
     * @throws LeadNotFoundException
     * @throws LeadUpdateFailedException
     */
    public final function update(string $id, LeadUpdateDto $dto): Lead
    {
        $lead = $this->item($id);

        $updated = $this->repository->update($lead, $dto);

        if (!$updated) {
            throw new LeadUpdateFailedException();
        }

        return $lead->fresh();
    }

    /**
     * @throws LeadNotFoundException
     * @throws LeadDeleteFailedException
     */
    public final function delete(string $id): bool
    {
        $lead = $this->item($id);

        $deleted = $this->repository->delete($lead);

        if (!$deleted) {
            throw new LeadDeleteFailedException();
        }

        return $deleted;
    }
}
