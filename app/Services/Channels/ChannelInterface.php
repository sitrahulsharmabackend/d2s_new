<?php

namespace App\Services\Channels;

use App\Models\Notification;
use App\Models\NotificationRecipient;

interface ChannelInterface
{
    public function send(
        NotificationRecipient $recipient,
        Notification $notification
    ): void;
}
