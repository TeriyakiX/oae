<?php

declare(strict_types=1);

namespace App\Services\Agency;

use App\DTOs\Agency\AgencyCreateDto;
use App\DTOs\Agency\AgencyListDto;
use App\DTOs\Agency\AgencyUpdateDto;
use App\Exceptions\Agency\AgencyCreateFailedException;
use App\Exceptions\Agency\AgencyDeleteFailedException;
use App\Exceptions\Agency\AgencyNotFoundException;
use App\Exceptions\Agency\AgencyUpdateEmptyDataException;
use App\Exceptions\Agency\AgencyUpdateFailedException;
use App\Models\Agency;
use App\Repositories\AgencyRepository;
use App\Services\SlugService;
use App\Validators\AgencyValidator;
use Illuminate\Database\Eloquent\Collection;

final readonly class AgencyService
{
    public function __construct(
        private AgencyRepository $repository,
        private AgencyValidator $validator,
        private SlugService $slugService,
    ) {}

    public final function list(AgencyListDto $dto): Collection
    {
        return $this->repository->list($dto);
    }

    /**
     * @throws AgencyNotFoundException
     */
    public final function item(string $id): Agency
    {
        $agency = $this->repository->item($id);

        if (!$agency) {
            throw new AgencyNotFoundException();
        }

        return $agency;
    }

    /**
     * @throws AgencyCreateFailedException
     */
    public final function create(AgencyCreateDto $dto): Agency
    {
        $slug = $this->slugService->generate(
            $dto->name,
            Agency::class,
            Agency::SLUG
        );

        $createDto = new AgencyCreateDto(
            name: $dto->name,
            slug: $slug,
            description: $dto->description,
            tagline: $dto->tagline,
            badge_type: $dto->badge_type,
            year_founded: $dto->year_founded,
            units_sold: $dto->units_sold,
            google_rating: $dto->google_rating,
            google_reviews_count: $dto->google_reviews_count,
            website: $dto->website,
            email: $dto->email,
            phone: $dto->phone,
            address: $dto->address,
            sort_order: $dto->sort_order,
            is_active: $dto->is_active,
            logo: $dto->logo,
            specs: $dto->specs,
        );

        $agency = $this->repository->create($createDto);

        if (!$agency) {
            throw new AgencyCreateFailedException();
        }

        return $agency;
    }

    /**
     * @throws AgencyNotFoundException
     * @throws AgencyUpdateEmptyDataException
     * @throws AgencyUpdateFailedException
     */
    public final function update(string $id, AgencyUpdateDto $dto): Agency
    {
        $agency = $this->item($id);

        $this->validator->validateUpdateData($dto);

        if ($dto->slug) {
            $this->validator->validateSlugUnique($dto->slug, $id);
        }

        $updated = $this->repository->update($agency, $dto);

        if (!$updated) {
            throw new AgencyUpdateFailedException();
        }

        return $updated;
    }

    /**
     * @throws AgencyNotFoundException
     * @throws AgencyDeleteFailedException
     */
    public final function delete(string $id): bool
    {
        $agency = $this->item($id);

        $deleted = $this->repository->delete($agency);

        if (!$deleted) {
            throw new AgencyDeleteFailedException();
        }

        return $deleted;
    }
}
