<?php

namespace App\Services;

use App\Mail\AdminNotificationMail;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AdminMailService
{
    /**
     * @param array{title: string, subject: string, details: array<string, mixed>} $data
     */
    public function send(string $userEmail, array $data): bool
    {
        try {
            Mail::to(config('mail.admin_address'))
                ->send(new AdminNotificationMail($userEmail, $data));

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }
}