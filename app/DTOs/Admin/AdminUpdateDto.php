<?php

declare(strict_types=1);

namespace App\DTOs\Admin;

use App\Models\Admin;

final readonly class AdminUpdateDto
{
    public function __construct(
        public ?string $name = null,
        public ?string $email = null,
        public ?string $password = null,
        public ?string $role = null,
    ) {}

    public final function toDatabaseArray(): array
    {
        $data = [];

        if ($this->name !== null) $data[Admin::NAME] = $this->name;
        if ($this->email !== null) $data[Admin::EMAIL] = $this->email;
        if ($this->password !== null) $data[Admin::PASSWORD] = bcrypt($this->password);
        if ($this->role !== null) $data[Admin::ROLE] = $this->role;

        return $data;
    }
}
