<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\DTOs\Admin\AdminListDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

final class AdminListRequest extends FormRequest
{
    public final function authorize(): bool
    {
        return true;
    }

    public final function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'in:admin,super_admin'],
            'order_by' => ['nullable', 'string', 'in:name,email,role,created_at'],
            'order_direction' => ['nullable', 'string', 'in:asc,desc'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'offset' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public final function toDto(): AdminListDto
    {
        return new AdminListDto(
            search: $this->input('search'),
            role: $this->input('role'),
            order_by: $this->input('order_by', 'created_at'),
            order_direction: $this->input('order_direction', 'desc'),
            limit: $this->input('limit') ? (int) $this->input('limit') : null,
            offset: $this->input('offset') ? (int) $this->input('offset') : null,
        );
    }
}
