<?php

declare(strict_types=1);

namespace App\DTOs\Lead;

use App\Models\Lead;

final readonly class LeadCreateDto
{
    public function __construct(
        public string $name,
        public string $phone,
        public ?string $email = null,
        public ?string $message = null,
        public ?string $agency_name = null,
        public ?string $ip = null,
        public ?string $user_agent = null,
    ) {}

    public final function toDatabaseArray(): array
    {
        return [
            Lead::NAME => $this->name,
            Lead::PHONE => $this->phone,
            Lead::EMAIL => $this->email,
            Lead::MESSAGE => $this->message,
            Lead::AGENCY_NAME => $this->agency_name,
            Lead::IP => $this->ip,
            Lead::USER_AGENT => $this->user_agent,
            Lead::STATUS => 'new',
            Lead::EMAIL_SENT => false,
            Lead::AMO_SENT => false,
        ];
    }
}
