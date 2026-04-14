<?php

namespace App\Repositories\School;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use App\Models\Notification;
use App\Models\NotificationRecipient;

class NotificationRepository implements NotificationRepositoryInterface
{
    protected $model;

    public function __construct(Notification $model, NotificationRecipient $mdl)
    {
        $this->model = $model;
        $this->mdl = $mdl;
    }

    public function dataTable($request,$is_api = false)
    {
        if($is_api) {
            $school_id = $request['school_id'];
        }else{
            $school_id = session('school_id') ?? 0;
        }

        $query = $this->model->query();
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }

        if($is_api) {
            $loggedInId = $request['logged_in_id'] ?? null;
            $sessionId  = $request['session_id'] ?? null;

            $query->whereHas('recipients', function ($q) use ($loggedInId) {
                if ($loggedInId) {
                    $q->where('receiver_id', $loggedInId);
                }
            });

            if(count($request['type']) > 0)
            {
                $query->whereIn('recipient_type', $request['type']);
            }

            if ($sessionId) {
                $query->where('session_id', $sessionId);
            }
        }

        return $query;
    }

    public function notificationList($request)
    {
        $loggedInId = $request['logged_in_id'] ?? null;
        
        $query = $this->mdl->query()->with('notification');
        
        if ($loggedInId > 0) {
            $query->where('receiver_id', $loggedInId);
        }

        $query->whereHas('notification', function ($q) use ($request) {
            $q->where('school_id', $request['school_id'])->where('session_id',$request['session_id']);
            if(count($request['type']) > 0) {
                $q->whereIn('recipient_type', $request['type']);
            }
            if ($request['session_id']) {
                $q->where('session_id', $request['session_id']);
            }
        });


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

    public function updateNotification($loggedIn)
    {
        NotificationRecipient::where('receiver_id', $loggedIn)
            ->where('status', 'sent')
            ->update([
                'status' => 'read'
            ]);

        return true;
    }
}
