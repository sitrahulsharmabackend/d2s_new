<?php

namespace App\Repositories\Interfaces;

use App\Models\Notification;

interface NotificationRepositoryInterface
{
    public function create(array $data): Notification;
}
