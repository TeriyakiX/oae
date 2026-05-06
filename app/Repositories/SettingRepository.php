<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;

final readonly class SettingRepository
{
    public final function all(): Collection
    {
        return Setting::query()
            ->orderBySortOrder()
            ->get();
    }

    public final function getByGroup(string $group): Collection
    {
        return Setting::query()
            ->byGroup($group)
            ->orderBySortOrder()
            ->get();
    }

    public final function getByKey(string $key): ?Setting
    {
        return Setting::query()
            ->byKey($key)
            ->first();
    }

    public final function getValue(string $key, mixed $default = null): mixed
    {
        $setting = $this->getByKey($key);

        if (!$setting) {
            return $default;
        }

        return $this->castValue($setting->value, $setting->type);
    }

    public final function update(array $settings): void
    {
        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(
                [Setting::KEY => $key],
                [Setting::VALUE => $value, Setting::TYPE => $this->detectType($value)]
            );
        }
    }

    private function detectType(mixed $value): string
    {
        if (is_array($value)) return 'array';
        if (is_bool($value)) return 'boolean';
        if (is_int($value)) return 'integer';
        return 'text';
    }

    private function castValue(mixed $value, string $type): mixed
    {
        return match ($type) {
            'boolean' => (bool) $value,
            'integer' => (int) $value,
            'array' => json_decode($value, true) ?? [],
            'json' => json_decode($value, true) ?? [],
            default => $value,
        };
    }
}
