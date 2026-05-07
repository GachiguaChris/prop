<?php

namespace App\Services\Notification;

use App\Enums\NotificationChannel;
use App\Models\User;
use Illuminate\Notifications\Notification;

class NotificationDispatcher
{
    public function send(User $user, Notification $notification): void
    {
        $channel = $user->preferred_channel ?? NotificationChannel::Email->value;

        if ($channel === NotificationChannel::Sms->value) {
            $smsBody = $this->renderSmsBody($notification, $user);

            if (mb_strlen($smsBody) > 160) {
                $channel = NotificationChannel::Email->value;
            }
        }

        $user->notify($notification->via($channel));
    }

    private function renderSmsBody(Notification $notification, User $user): string
    {
        if (method_exists($notification, 'toSms')) {
            return $notification->toSms($user);
        }
        return '';
    }
}
