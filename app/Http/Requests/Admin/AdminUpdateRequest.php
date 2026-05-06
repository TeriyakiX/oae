<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\DTOs\Admin\AdminUpdateDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

final class AdminUpdateRequest extends FormRequest
{
    public final function authorize(): bool
    {
        $user = Auth::guard('admin')->user();
        return $user && $user->role === 'super_admin';
    }

    public final function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'unique:admins,email,' . $this->route('id')],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['nullable', 'string', 'in:admin,super_admin'],
        ];
    }

    public final function toDto(): AdminUpdateDto
    {
        return new AdminUpdateDto(
            name: $this->input('name'),
            email: $this->input('email'),
            password: $this->input('password'),
            role: $this->input('role'),
        );
    }
}
