<?php

declare(strict_types=1);

namespace App\Http\Resources\Setting;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Setting
 */
final class SettingResource extends JsonResource
{
    public final function toArray(Request $request): array
    {
        return [
            Setting::KEY => $this->key,
            Setting::VALUE => $this->value,
            Setting::GROUP => $this->group,
            Setting::TYPE => $this->type,
            Setting::SORT_ORDER => $this->sort_order,
        ];
    }
}
