<?php

declare(strict_types=1);

namespace App\Services\Mail;

use App\Models\Lead;
use App\Services\Setting\SettingService;
use Illuminate\Support\Facades\Mail;

final readonly class LeadMailService
{
    public function __construct(
        private SettingService $settings,
    ) {}

    public function sendNewLeadNotification(Lead $lead): void
    {
        $adminEmail = $this->settings->getValue('admin_email', env('ADMIN_EMAIL'));

        Mail::send('emails.lead-notification', ['lead' => $lead], function ($message) use ($adminEmail, $lead) {
            $message->to($adminEmail)
                ->subject('Новая заявка от ' . $lead->name);
        });

        $lead->update(['email_sent' => true]);
    }
}
