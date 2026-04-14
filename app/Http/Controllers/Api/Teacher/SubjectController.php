<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Enums\ExamAllType;
use App\Enums\SubjectType;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Http\Resources\HomeworkTeacherResource;
use App\Repositories\Backend\{SubjectRepository};
use App\Repositories\School\{HomeworkRepository};
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class SubjectController extends ApiBaseController
{
    protected $SubjectRepository;
    protected $HomeworkRepository;

    public function __construct(SubjectRepository $SubjectRepository,HomeworkRepository $HomeworkRepository)
    {
        $this->SubjectRepository = $SubjectRepository;
        $this->HomeworkRepository = $HomeworkRepository;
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

    public function teacherAssign( Request $request)
    {
        $validator = Validator::make($request->all(), [
            'class_id' => 'required|exists:class_assign_schools,class_id',
            'section' => 'required',
            'assignments' => 'required|array|min:1',

            'assignments.*.subject_id' => 'required|exists:subject_assign_schools,subject_id',
            'assignments.*.teacher_id' => 'nullable|exists:teachers,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $res = $this->SubjectRepository->teacherAssign($request);
        return $this->success($res);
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
}
