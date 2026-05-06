<?php

declare(strict_types=1);

namespace App\Validators;

use App\DTOs\Agency\AgencyUpdateDto;
use App\Exceptions\Agency\AgencySlugExistsException;
use App\Exceptions\Agency\AgencyUpdateEmptyDataException;
use App\Models\Agency;

final readonly class AgencyValidator
{
    /**
     * @throws AgencyUpdateEmptyDataException
     */
    public final function validateUpdateData(AgencyUpdateDto $dto): void
    {
        $data = $dto->toDatabaseArray();

        if (empty($data) && !$dto->logo && $dto->remove_logo !== true) {
            throw new AgencyUpdateEmptyDataException();
        }
    }

    /**
     * @throws AgencySlugExistsException
     */
    public final function validateSlugUnique(string $slug, ?string $excludeId = null): void
    {
        $query = Agency::query()->where(Agency::SLUG, $slug);

        if ($excludeId) {
            $query->where(Agency::ID, '!=', $excludeId);
        }

        if ($query->exists()) {
            throw new AgencySlugExistsException();
        }
    }
}
