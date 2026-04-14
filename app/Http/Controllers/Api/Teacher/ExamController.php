<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Enums\ExamAllType;
use App\Enums\SubjectType;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Http\Resources\ExamResultResource;
use App\Repositories\Backend\{ExamRepository};
use App\Repositories\School\{ExamMaxMarksRepository, ExamScheduleRepository};
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class ExamController extends ApiBaseController
{
    protected $ExamMaxMarksRepository;
    protected $ExamScheduleRepository;

    public function __construct(ExamMaxMarksRepository $ExamMaxMarksRepository, ExamScheduleRepository $ExamScheduleRepository)
    {
        $this->ExamMaxMarksRepository = $ExamMaxMarksRepository;
        $this->ExamScheduleRepository = $ExamScheduleRepository;
    }

    public function examScheduleView(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }
        $data = [];
        $data['class_id'] = request('class_id', 0);
        $data['section_id'] = request('section_id', 0);
        $data['subject_id'] = request('subject_id', 0);
        $data['school_id'] = request('school_id', 0);
        $data['exam_id'] = request('exam_id', 0);

        $list = $this
            ->ExamScheduleRepository
            ->examScheduleView($request);
        return $this->success($list);
    }

    public function examByClass(Request $request)
    {
        $data['class_id'] = $request->class_id;
        $data['school_id'] = auth('sanctum')->user()->teacher->school_id;

        $res = $this->ExamMaxMarksRepository->examByClass($data);
       if($res) {
         return $this->success($res);   
       }
       return $this->error('No mark found.');   
       
    }


    public function subjectByClass(Request $request)
    {
        $res = $this->ExamScheduleRepository->subjectByClass($request);
        if($res) {
         return $this->success($res);   
       }
       return $this->error('No mark found.');   
       
    }

    public function studentsMark(Request $request)
    {
       // $rules = [
       //      'school_id' => 'required|schools,id',
       //      'class_id' => 'required|schools,id',
       //      'date' => 'required'
       //  ];

       //  $validator = Validator::make($request->all(), $rules);
       //  if ($validator->fails()) {
       //      ValidationError($validator);
       //  }

       $res = $this->ExamMaxMarksRepository->ExamStudentsMark($request);
       if($res) {
         return $this->success($res);   
       }
       
       return $this->error('No mark found.');   
       
    }

    public function saveStudentsMark(Request $request)
    {
       $rules = [
            'school_id'   => 'required',
            'exam_id'     => 'required',
            'subject_id'  => 'required',
            'class_id'    => 'required',
            'teacher_id'  => 'required',

            'students'                => 'required|array|min:1',
            'students.*.student_id'   => 'required',
            'students.*.marks'        => 'required|numeric|min:0|max:100',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            ValidationError($validator);
        }

       $res = $this->ExamMaxMarksRepository->saveExamMark($request);
       if($res['status']) {
         return $this->success($res['message']);   
       }
       
       return $this->error($res['message']);   
       
    }

    public function saveExamSchedule(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'school_id' => 'required|exists:schools,id',
            'exam_id' => 'required',
            'class_id' => 'required',
            'section_id' => 'required',
            'session_id' => 'required|exists:sessions,id',
            'exam_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',

            'subjects' => 'required|array|min:1',
            'subjects.*.subject_id' => 'required',
            // 'subjects.*.max_marks' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            ValidationError($validator);
        }

        $res = $this->ExamScheduleRepository->saveExamSchedule($request);
        
        if($res['status']) {
         return $this->success([],$res['message']);   
       }
       
        return $this->error($res['msg_1']);
    }

}
