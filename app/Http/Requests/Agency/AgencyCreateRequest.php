<?php

declare(strict_types=1);

namespace App\Http\Requests\Agency;

use App\DTOs\Agency\AgencyCreateDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

final class AgencyCreateRequest extends FormRequest
{
    public final function authorize(): bool
    {
        return true;
    }

    public final function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'badge_type' => ['nullable', 'string', 'in:good,gold-pick,note'],
            'year_founded' => ['nullable', 'integer', 'min:1800', 'max:' . date('Y')],
            'units_sold' => ['nullable', 'string', 'max:50'],
            'google_rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'google_reviews_count' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'max:5120'],
            'specs' => ['nullable', 'array'],
        ];
    }

    public final function toDto(): AgencyCreateDto
    {
        return new AgencyCreateDto(
            name: $this->validated('name'),
            slug: '',
            description: $this->validated('description'),
            tagline: $this->validated('tagline'),
            badge_type: $this->validated('badge_type'),
            year_founded: $this->validated('year_founded') !== null ? (int) $this->validated('year_founded') : null,
            units_sold: $this->validated('units_sold'),
            google_rating: $this->validated('google_rating') !== null ? (float) $this->validated('google_rating') : null,
            google_reviews_count: $this->validated('google_reviews_count'),
            website: $this->validated('website'),
            email: $this->validated('email'),
            phone: $this->validated('phone'),
            address: $this->validated('address'),
            sort_order: (int) ($this->validated('sort_order') ?? 0),
            is_active: $this->validated('is_active') ?? true,
            logo: $this->file('logo'),
            specs: $this->validated('specs') ?? [],
        );
    }
}
