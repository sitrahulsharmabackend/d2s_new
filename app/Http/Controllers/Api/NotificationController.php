<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\School\{NotificationRepository};

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;
use DB;

class NotificationController extends ApiBaseController
{
    private $NotificationRepository;
    public function __construct(NotificationRepository $NotificationRepository) {
        $this->NotificationRepository = $NotificationRepository;
    }

    public function index(Request $request)
    {
        // $user = auth('sanctum')->user();
        // if (!$user) {
        //     AuthenticationError('Unauthenticated');
        // }
        // $type = [];
        // $loggedIn = null;
        // if($request->request_student_id)
        // {
        //     $loggedIn = $request->request_student_id;
        //     $type = ['class_wise','student','hostel_student','transport_student','all_students','all_student_staff'];
        // }else if($request->request_teacher_id)
        // {
        //     $type = ['staff','all_student_staff'];
        //     $loggedIn = $request->teacher_details?->user_id;
        // }

        // $post = ['session_id' => $request->request_session_id,'school_id' => $request->request_school_id,'logged_in_id'=> $loggedIn,'type'=>$type];

        // $list = $this->NotificationRepository->dataTable($post,true)->orderBy('created_at','desc')->limit(50)->get();

        // return $this->success($list);

        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }
    
        $type = [];
        $loggedIn = null;

        if($request->request_envelope_id)
        {
            $loggedIn = $request->request_envelope_id;
            $type = ['class_wise','student','hostel_student','transport_student','all_students','all_student_staff'];
        }else if($request->request_teacher_id)
        {
            $type = ['staff','all_student_staff'];
            $loggedIn = $request->teacher_details?->user_id;
        }


        $post = ['session_id' => $request->request_session_id,'school_id' => $request->request_school_id,'logged_in_id'=> $loggedIn,'type'=>$type];

        $q = $this->NotificationRepository->notificationList($post);
        $list = $q->orderBy('created_at','desc')->limit(50)->get();


         $sentCount = (clone $q->where('status','sent'))->count();

        return $this->success([
            'sent_count' => $sentCount,
            'list' => $list
        ]);
    }

    public function forNotificationList(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }
    
        $type = [];
        $loggedIn = null;

        if($request->request_envelope_id)
        {
            $loggedIn = $request->request_envelope_id;
            $type = ['class_wise','student','hostel_student','transport_student','all_students','all_student_staff'];
        }else if($request->request_teacher_id)
        {
            $type = ['staff','all_student_staff'];
            $loggedIn = $request->teacher_details?->user_id;
        }


        $post = ['session_id' => $request->request_session_id,'school_id' => $request->request_school_id,'logged_in_id'=> $loggedIn,'type'=>$type];

        $q = $this->NotificationRepository->notificationList($post);
        $list = $q->orderBy('created_at','desc')->limit(50)->get();


         $sentCount = (clone $q->where('status','sent'))->count();

        return $this->success([
            'sent_count' => $sentCount,
            'list' => $list
        ]);
    }

    public function updateNotificationStatus(Request $request)
    {
        $loggedIn = 0;
        if($request->request_envelope_id)
        {
            $loggedIn = $request->request_envelope_id;
        }else if($request->request_teacher_id)
        {
            
            $loggedIn = $request->teacher_details?->user_id;
        }

        $list = $this->NotificationRepository->updateNotification($loggedIn);
        return $this->success($list,'Successfully Updated.');
    }

}
