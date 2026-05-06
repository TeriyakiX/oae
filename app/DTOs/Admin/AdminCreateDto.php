<?php

declare(strict_types=1);

namespace App\DTOs\Admin;

use App\Models\Admin;

final readonly class AdminCreateDto
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $role = 'admin',
    ) {}

    public final function toDatabaseArray(): array
    {
        return [
            Admin::NAME => $this->name,
            Admin::EMAIL => $this->email,
            Admin::PASSWORD => bcrypt($this->password),
            Admin::ROLE => $this->role,
        ];
    }
}
