<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\DTOs\Admin\AdminCreateDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

final class AdminCreateRequest extends FormRequest
{
    public final function authorize(): bool
    {
        $user = Auth::guard('admin')->user();
        return $user && $user->role === 'super_admin';
    }

    public final function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:admins,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['nullable', 'string', 'in:admin,super_admin'],
        ];
    }

    public final function toDto(): AdminCreateDto
    {
        return new AdminCreateDto(
            name: $this->validated('name'),
            email: $this->validated('email'),
            password: $this->validated('password'),
            role: $this->validated('role', 'admin'),
        );
    }
}
