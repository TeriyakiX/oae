<?php

declare(strict_types=1);

namespace App\Http\Requests\Lead;

use App\DTOs\Lead\LeadUpdateDto;
use App\Enums\Lead\LeadStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

final class LeadUpdateRequest extends FormRequest
{
    public final function authorize(): bool
    {
        return Auth::check();
    }

    public final function rules(): array
    {
        return [
            'status' => ['nullable', 'string', Rule::in(LeadStatusEnum::getValues())],
            'email_sent' => ['nullable', 'boolean'],
            'amo_sent' => ['nullable', 'boolean'],
        ];
    }

    public final function toDto(): LeadUpdateDto
    {
        return new LeadUpdateDto(
            status: $this->input('status'),
            email_sent: $this->input('email_sent'),
            amo_sent: $this->input('amo_sent'),
        );
    }
}
