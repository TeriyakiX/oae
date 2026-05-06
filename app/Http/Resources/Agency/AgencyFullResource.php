<?php

declare(strict_types=1);

namespace App\Http\Resources\Agency;

use App\Models\Agency;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Agency
 */
final class AgencyFullResource extends JsonResource
{
    public final function toArray(Request $request): array
    {
        return [
            Agency::ID => $this->id,
            Agency::NAME => $this->name,
            Agency::SLUG => $this->slug,
            Agency::DESCRIPTION => $this->description,
            Agency::TAGLINE => $this->tagline,
            Agency::BADGE_TYPE => $this->badge_type,
            'badge_label' => $this->getBadgeLabel(),
            Agency::YEAR_FOUNDED => $this->year_founded,
            Agency::UNITS_SOLD => $this->units_sold,
            Agency::GOOGLE_RATING => (float) $this->google_rating,
            Agency::GOOGLE_REVIEWS_COUNT => $this->google_reviews_count,
            Agency::SPECS => $this->specs,
            Agency::WEBSITE => $this->website,
            Agency::EMAIL => $this->email,
            Agency::PHONE => $this->phone,
            Agency::ADDRESS => $this->address,
            Agency::SORT_ORDER => $this->sort_order,
            Agency::IS_ACTIVE => $this->is_active,
            Agency::CREATED_AT => $this->created_at,
            Agency::UPDATED_AT => $this->updated_at,
        ];
    }

    private function getBadgeLabel(): ?string
    {
        return match ($this->badge_type) {
            'good' => 'Надёжный выбор',
            'gold-pick' => '★ Выбор редакции 2026',
            'note' => 'На заметку',
            default => null,
        };
    }
}
