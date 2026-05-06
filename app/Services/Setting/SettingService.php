<?php

declare(strict_types=1);

namespace App\Services\Setting;

use App\Repositories\SettingRepository;
use Illuminate\Support\Collection;

final readonly class SettingService
{
    public function __construct(
        private SettingRepository $repository,
    ) {}

    public final function all(): Collection
    {
        return $this->repository->all();
    }

    public final function getByGroup(string $group): Collection
    {
        return $this->repository->getByGroup($group);
    }

    public final function getValue(string $key, mixed $default = null): mixed
    {
        return $this->repository->getValue($key, $default);
    }

    public final function update(array $settings): void
    {
        $this->repository->update($settings);
    }
}
