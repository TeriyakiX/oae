<?php

declare(strict_types=1);

namespace App\Http\Resources\Lead;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Lead
 */
final class LeadFullResource extends JsonResource
{
    public final function toArray(Request $request): array
    {
        return [
            Lead::ID => $this->id,
            Lead::NAME => $this->name,
            Lead::PHONE => $this->phone,
            Lead::EMAIL => $this->email,
            Lead::MESSAGE => $this->message,
            Lead::AGENCY_NAME => $this->agency_name,
            Lead::STATUS => $this->status,
            'status_label' => $this->getStatusLabel(),
            Lead::IP => $this->ip,
            Lead::USER_AGENT => $this->user_agent,
            Lead::EMAIL_SENT => $this->email_sent,
            Lead::CREATED_AT => $this->created_at?->toISOString(),
            Lead::UPDATED_AT => $this->updated_at?->toISOString(),
        ];
    }

    private function getStatusLabel(): string
    {
        return match ($this->status) {
            'new' => 'Новая',
            'processing' => 'В работе',
            'completed' => 'Закрыта',
            'rejected' => 'Отклонена',
            default => $this->status,
        };
    }
}
