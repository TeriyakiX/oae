<?php

declare(strict_types=1);

namespace App\QueryBuilders\Agency;

use App\Enums\Agency\AgencyBadgeEnum;
use App\Models\Agency;
use Illuminate\Database\Eloquent\Builder;

/**
 * @mixin Agency
 */
final class AgencyQueryBuilder extends Builder
{
    public final function search(?string $search): self
    {
        if (empty($search)) {
            return $this;
        }

        $words = explode(' ', $search);

        return $this->where(function (self $builder) use ($words) {
            foreach ($words as $word) {
                $builder->where(Agency::NAME, 'LIKE', "%$word%")
                    ->orWhere(Agency::DESCRIPTION, 'LIKE', "%$word%")
                    ->orWhere(Agency::TAGLINE, 'LIKE', "%$word%");
            }
        });
    }

    public final function active(bool $isActive = true): self
    {
        return $this->where(Agency::IS_ACTIVE, $isActive);
    }

    public final function byBadge(?AgencyBadgeEnum $badge): self
    {
        if (!$badge) {
            return $this;
        }

        return $this->where(Agency::BADGE_TYPE, $badge->value);
    }

    public final function orderBySortOrder(string $direction = 'asc'): self
    {
        return $this->orderBy(Agency::SORT_ORDER, $direction);
    }

    public final function withLogo(): self
    {
        return $this->with(['media']);
    }
}
