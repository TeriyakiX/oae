<?php

declare(strict_types=1);

namespace App\DTOs\Lead;

use App\Models\Lead;

final readonly class LeadUpdateDto
{
    public function __construct(
        public ?string $status = null,
        public ?bool $email_sent = null,
        public ?bool $amo_sent = null,
    ) {}

    public final function toDatabaseArray(): array
    {
        $data = [];

        if ($this->status !== null) $data[Lead::STATUS] = $this->status;
        if ($this->email_sent !== null) $data[Lead::EMAIL_SENT] = $this->email_sent;
        if ($this->amo_sent !== null) $data[Lead::AMO_SENT] = $this->amo_sent;

        if (!empty($data)) {
            $data[Lead::PROCESSED_AT] = now();
        }

        return $data;
    }
}
