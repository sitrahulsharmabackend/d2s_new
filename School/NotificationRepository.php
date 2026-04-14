<?php

namespace App\Repositories\School;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use App\Models\Notification;

class NotificationRepository implements NotificationRepositoryInterface
{
    protected $model;

    public function __construct(Notification $model)
    {
        $this->model = $model;
    }

    public function dataTable($request)
    {
        $school_id = session('school_id') ?? 0;

        $query = $this->model->query();
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }

        return $query;
    }

    public function create(array $data): Notification
    {
        return $this->model->create([
            'school_id' => $data['school_id'],
            'session_id' => $data['session_id'],
            'title' => $data['title'],
            'recipient_type' => $data['recipient_type'],
            'mode' => $data['mode'],
            'template_id' => $data['template_id'] ?? null,
            'send_via' => $data['send_via'] ?? 'APP',
            'message' => $data['message'] ?? null,
            'filters' => $data['filters'] ?? null,
            'status' => 'pending',
        ]);
    }
}
