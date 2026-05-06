<?php

declare(strict_types=1);

namespace App\Http\Requests\Lead;

use App\DTOs\Lead\LeadListDto;
use Illuminate\Foundation\Http\FormRequest;

final class LeadListRequest extends FormRequest
{
    public final function authorize(): bool
    {
        return true;
    }

    public final function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'in:new,processing,completed,rejected'],
            'email_sent' => ['nullable', 'boolean'],
            'order_by' => ['nullable', 'string', 'in:name,status,created_at'],
            'order_direction' => ['nullable', 'string', 'in:asc,desc'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'offset' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public final function toDto(): LeadListDto
    {
        return new LeadListDto(
            search: $this->input('search'),
            status: $this->input('status'),
            email_sent: $this->input('email_sent') !== null ? (bool) $this->input('email_sent') : null,
            order_by: $this->input('order_by', 'created_at'),
            order_direction: $this->input('order_direction', 'desc'),
            limit: $this->input('limit') ? (int) $this->input('limit') : null,
            offset: $this->input('offset') ? (int) $this->input('offset') : null,
        );
    }
}
