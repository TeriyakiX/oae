<?php

declare(strict_types=1);

namespace App\DTOs\Setting;

use App\Models\Setting;

final readonly class SettingUpdateDto
{
    public function __construct(
        public array $settings,
    ) {}

    public final function toArray(): array
    {
        return $this->settings;
    }
}
