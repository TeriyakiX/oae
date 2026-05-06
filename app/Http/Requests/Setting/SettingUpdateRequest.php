<?php

declare(strict_types=1);

namespace App\Http\Requests\Setting;

use App\DTOs\Setting\SettingUpdateDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

final class SettingUpdateRequest extends FormRequest
{
    public final function authorize(): bool
    {
        return Auth::check();
    }

    public final function rules(): array
    {
        return [
            'settings' => ['required', 'array'],
        ];
    }

    public final function toDto(): SettingUpdateDto
    {
        return new SettingUpdateDto(
            settings: $this->validated('settings'),
        );
    }
}
