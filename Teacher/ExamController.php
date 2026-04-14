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

    public function index()
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }
        $data = [];
        $data['class_id'] = request('request_class_id', 0);
        $data['section_id'] = request('request_section_id', 0);
        $data['school_id'] = request('request_school_id', 0);

        $list = $this
            ->SubjectRepository
            ->getSubjectToClass($data['school_id'], $data['class_id'], $data['section_id'])
            ->flatMap(function ($item) {
                $records = [];

                // exam_type mapping
                if ($item->exam_type == 2) {
                    $examTypes = [2, 3];
                } elseif ($item->exam_type == 3) {
                    $examTypes = [4, 5];
                } else {
                    $examTypes = [$item->exam_type];
                }

                foreach ($examTypes as $examType) {
                    $encrypted_subject_id = encrypt_string($item->subject_id . '_' . $examType);

                    $records[] = [
                        'id' => $encrypted_subject_id,
                        'exam_type' => ExamAllType::nameById($examType),
                        // 'type' => SubjectType::nameById($item->type),
                        'subject_name' => $item->subject_name,
                    ];
                }

                return $records;
            })
            ->values();
        return $this->success($list);
    }

    function classBySubject(Request $request)
    {
        $rules = [
            'id' => 'required|string',  // encrypted subject_id_exam_type
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            ValidationError($validator);
        }

        try {
            [$class_id, $section_id] = explode('_', decrypt_string($request->id));
        } catch (\Exception $e) {
            NotFoundError('Invalid ID');
        }

        $request->merge([
            'class_id' => $class_id,
            'section_id' => $section_id,
            'date' => $request->date ?? now()
        ]);

        $list = $this
            ->SubjectRepository
            ->getSubjectToClass($request->request_school_id, $class_id, $section_id);
        $res = HomeworkTeacherResource::collection($list);
        return $this->success($res);
    }

    function store(Request $request)
    {
        $rules = [
            'id' => 'required|string',  // encrypted subject_id_exam_type
            'date' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            ValidationError($validator);
        }

        try {
            [$class_id, $section_id] = explode('_', decrypt_string($request->id));
        } catch (\Exception $e) {
            NotFoundError('Invalid ID');
        }

        $request->merge([
            'class_id' => $class_id,
            'section_id' => $section_id,
            'date' => $request->date ?? now()
        ]);

        $status = $this
            ->HomeworkRepository
            ->setHomeworkToClass($request, true);
        if ($status) {
            return $this->success([], 'Homework assigned successfully.');
        } else {
            return $this->error('Something Went wrong.');
        }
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
         return $this->success($res);   
       }
       
       return $this->error($res['message']);   
       
    }

}
