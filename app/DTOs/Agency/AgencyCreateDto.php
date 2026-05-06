<?php

declare(strict_types=1);

namespace App\DTOs\Agency;

use App\Models\Agency;
use Illuminate\Http\UploadedFile;

final readonly class AgencyCreateDto
{
    public function __construct(
        public string $name,
        public string $slug,
        public ?string $description = null,
        public ?string $tagline = null,
        public ?string $badge_type = null,
        public ?int $year_founded = null,
        public ?string $units_sold = null,
        public ?float $google_rating = null,
        public ?string $google_reviews_count = null,
        public ?string $website = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $address = null,
        public int $sort_order = 0,
        public bool $is_active = true,
        public ?UploadedFile $logo = null,
        public array $specs = [],
    ) {}

    public final function toDatabaseArray(): array
    {
        return [
            Agency::NAME => $this->name,
            Agency::SLUG => $this->slug,
            Agency::DESCRIPTION => $this->description,
            Agency::TAGLINE => $this->tagline,
            Agency::BADGE_TYPE => $this->badge_type,
            Agency::YEAR_FOUNDED => $this->year_founded,
            Agency::UNITS_SOLD => $this->units_sold,
            Agency::GOOGLE_RATING => $this->google_rating,
            Agency::GOOGLE_REVIEWS_COUNT => $this->google_reviews_count,
            Agency::WEBSITE => $this->website,
            Agency::EMAIL => $this->email,
            Agency::PHONE => $this->phone,
            Agency::ADDRESS => $this->address,
            Agency::SORT_ORDER => $this->sort_order,
            Agency::IS_ACTIVE => $this->is_active,
            Agency::SPECS => json_encode($this->specs),
        ];
    }
}
