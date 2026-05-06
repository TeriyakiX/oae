<?php

declare(strict_types=1);

namespace App\Http\Requests\Agency;

use App\DTOs\Agency\AgencyListDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

final class AgencyListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public final function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'badge_type' => ['nullable', 'string', 'in:good,gold-pick,note'],
            'order_by' => ['nullable', 'string', 'in:name,sort_order,year_founded,created_at'],
            'order_direction' => ['nullable', 'string', 'in:asc,desc'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'offset' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public final function toDto(): AgencyListDto
    {
        return new AgencyListDto(
            search: $this->input('search'),
            is_active: $this->input('is_active'),
            badge_type: $this->input('badge_type'),
            order_by: $this->input('order_by', 'sort_order'),
            order_direction: $this->input('order_direction', 'asc'),
            limit: $this->input('limit') ? (int) $this->input('limit') : null,
            offset: $this->input('offset') ? (int) $this->input('offset') : null,
        );
    }
}
