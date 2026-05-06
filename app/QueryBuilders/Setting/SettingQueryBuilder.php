<?php

declare(strict_types=1);

namespace App\QueryBuilders\Setting;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;

/**
 * @mixin Setting
 */
final class SettingQueryBuilder extends Builder
{
    public final function byGroup(string $group): self
    {
        return $this->where(Setting::GROUP, $group);
    }

    public final function byKey(string $key): self
    {
        return $this->where(Setting::KEY, $key);
    }

    public final function orderBySortOrder(string $direction = 'asc'): self
    {
        return $this->orderBy(Setting::SORT_ORDER, $direction);
    }
}
