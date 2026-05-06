<?php

declare(strict_types=1);

namespace App\DTOs\Agency;

use App\Models\Agency;
use Illuminate\Http\UploadedFile;

final readonly class AgencyUpdateDto
{
    public function __construct(
        public ?string $name = null,
        public ?string $slug = null,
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
        public ?int $sort_order = null,
        public ?bool $is_active = null,
        public ?UploadedFile $logo = null,
        public ?bool $remove_logo = null,
        public ?array $specs = null,
    ) {}

    public final function toDatabaseArray(): array
    {
        $data = [];

        if ($this->name !== null) $data[Agency::NAME] = $this->name;
        if ($this->slug !== null) $data[Agency::SLUG] = $this->slug;
        if ($this->description !== null) $data[Agency::DESCRIPTION] = $this->description;
        if ($this->tagline !== null) $data[Agency::TAGLINE] = $this->tagline;
        if ($this->badge_type !== null) $data[Agency::BADGE_TYPE] = $this->badge_type;
        if ($this->year_founded !== null) $data[Agency::YEAR_FOUNDED] = $this->year_founded;
        if ($this->units_sold !== null) $data[Agency::UNITS_SOLD] = $this->units_sold;
        if ($this->google_rating !== null) $data[Agency::GOOGLE_RATING] = $this->google_rating;
        if ($this->google_reviews_count !== null) $data[Agency::GOOGLE_REVIEWS_COUNT] = $this->google_reviews_count;
        if ($this->website !== null) $data[Agency::WEBSITE] = $this->website;
        if ($this->email !== null) $data[Agency::EMAIL] = $this->email;
        if ($this->phone !== null) $data[Agency::PHONE] = $this->phone;
        if ($this->address !== null) $data[Agency::ADDRESS] = $this->address;
        if ($this->sort_order !== null) $data[Agency::SORT_ORDER] = $this->sort_order;
        if ($this->is_active !== null) $data[Agency::IS_ACTIVE] = $this->is_active;
        if ($this->specs !== null) $data[Agency::SPECS] = json_encode($this->specs);

        return $data;
    }
}
