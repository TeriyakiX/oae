<?php

declare(strict_types=1);

namespace App\Http\Requests\Agency;

use App\DTOs\Agency\AgencyUpdateDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

final class AgencyUpdateRequest extends FormRequest
{
    public final function authorize(): bool
    {
        return true;
    }

    public final function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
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
            'remove_logo' => ['nullable', 'boolean'],
            'specs' => ['nullable', 'array'],
        ];
    }

    public final function toDto(): AgencyUpdateDto
    {
        return new AgencyUpdateDto(
            name: $this->input('name'),
            slug: $this->input('slug'),
            description: $this->input('description'),
            tagline: $this->input('tagline'),
            badge_type: $this->input('badge_type'),
            year_founded: $this->input('year_founded') !== '' ? (int) $this->input('year_founded') : null,
            units_sold: $this->input('units_sold'),
            google_rating: $this->input('google_rating') !== '' ? (float) $this->input('google_rating') : null,
            google_reviews_count: $this->input('google_reviews_count'),
            website: $this->input('website'),
            email: $this->input('email'),
            phone: $this->input('phone'),
            address: $this->input('address'),
            sort_order: $this->input('sort_order') !== '' ? (int) $this->input('sort_order') : null,
            is_active: $this->boolean('is_active'),
            logo: $this->file('logo'),
            remove_logo: $this->boolean('remove_logo'),
            specs: $this->input('specs'),
        );
    }
}
