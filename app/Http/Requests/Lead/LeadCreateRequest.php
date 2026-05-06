<?php

declare(strict_types=1);

namespace App\Http\Requests\Lead;

use App\DTOs\Lead\LeadCreateDto;
use Illuminate\Foundation\Http\FormRequest;

final class LeadCreateRequest extends FormRequest
{
    public final function authorize(): bool
    {
        return true;
    }

    public final function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'message' => ['nullable', 'string'],
            'agency_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    public final function toDto(): LeadCreateDto
    {
        return new LeadCreateDto(
            name: $this->validated('name'),
            phone: $this->validated('phone'),
            email: $this->validated('email'),
            message: $this->validated('message'),
            agency_name: $this->validated('agency_name'),
            ip: $this->ip(),
            user_agent: $this->userAgent(),
        );
    }
}
