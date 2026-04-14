<?php

namespace App\Http\Controllers\Api\Students;

use App\Enums\ExamAllType;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Http\Resources\ExamResultResource;
use App\Models\Exam;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentEnvelope;
use App\Models\Subject;
use App\Models\User;
use App\Repositories\Backend\{ExamRepository};
use App\Repositories\School\{ExamScheduleRepository, ExamMaxMarksRepository};
use App\Repositories\School\HomeworkRepository;
use App\Repositories\School\StudentRepository;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class ExamController extends ApiBaseController
{
    protected $ExamScheduleRepository;
    protected $ExamRepository;
    protected $ExamMaxMarksRepository;

    public function __construct(ExamScheduleRepository $ExamScheduleRepository, ExamRepository $ExamRepository, ExamMaxMarksRepository $ExamMaxMarksRepository)
    {
        $this->ExamScheduleRepository = $ExamScheduleRepository;
        $this->ExamRepository = $ExamRepository;
        $this->ExamMaxMarksRepository = $ExamMaxMarksRepository;
    }

    public function index()
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }

        $list = $this->ExamScheduleRepository->datatable(request(), true);

        return $this->success([
            'list' => $list,
        ]);
    }

    public function masters()
    {
        $filter = ['class_id' => request('request_class_id'), 'section_id' => request('request_section_id'), 'session_id' => request('request_session_id'), 'school_id' => request('request_school_id')];
        $list = $this->ExamScheduleRepository->getExamSchedules($filter, 'by_class');

        return $this->success([
            'list' => $list,
        ]);
    }

    public function resultById()
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }

        $exam_id = request('exam_id');

        $filter = ['session_id' => request('request_session_id'),'school_id' => request('request_school_id'),'class_id' => request('request_class_id'), 'section_id' => request('request_section_id'), 'exam_id' => $exam_id, 'student_id' => request('request_envelope_id')];
        $results = $this->ExamMaxMarksRepository->getStudentMarks($filter, false, true);

        return $this->success([
            'list' => ExamResultResource::collection($results),
            'summary' => $this->ExamMaxMarksRepository->resultSummary($results),
        ]);
    }

    public function getExamWisePerformance(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $rules = [
            'id' => 'required',  // encrypted subject_id_exam_type
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            ValidationError($validator);
        }

        $studentId = request('request_envelope_id');
        $exam_id = request('id');

        $class_id = request('request_class_id');
        $section_id = request('request_section_id');
        $school_id = request('request_school_id');
        $session_id = request('request_session_id');

        // Step 1: Get all exams for this subject
        $exams = DB::table('exam_schedule_subjects as ess')
            ->join('subjects as s', 's.id', '=', 'ess.subject_id')
            ->join('exam_schedules as es', 'es.id', '=', 'ess.exam_schedule_id')
            ->where('es.school_id', $school_id)
            ->where('es.exam_id', $exam_id)
            ->where('es.session_id', $session_id)
            ->where('ess.class_id', $class_id)
            ->where('ess.section_id', $section_id)
            ->where('ess.status', 1)
            ->select('s.id as subject_id', 's.name as subject_name', 'ess.exam_type')
            ->get();

        $result = [];

        $colors = $this->getUniqueColors($exams->count());

        foreach ($exams as $index => $exam) {
            $subjectId = $exam->subject_id;
            $exam_type = $exam->exam_type;

            $where = [
                'subject_id' => $subjectId,
                'exam_type' => $exam_type,
                'exam_id' => $exam_id,
                'school_id' => $school_id,
                'class_id' => $class_id,
                'section_id' => $section_id,
                'session_id' => $session_id,
            ];

            $marksVal = DB::table('exam_marks')
                ->where('student_id', $studentId)
                ->where($where)
                ->sum('marks');  // sum in case multiple entries

            $maxVal = DB::table('exam_max_marks')
                ->where($where)
                ->sum('max_marks');

            $percentage = $maxVal ? round(($marksVal / $maxVal) * 100, 2) : 0;

            $result[] = [
                'subject' => $exam->subject_name,
                'exam_type' => ExamAllType::nameById($exam_type),
                'value' => $percentage,
                'color' => $colors[$index] ?? sprintf('#%06X', mt_rand(0, 0xFFFFFF)),
            ];
        }

        // Final response
        $data = [
            'schoolName' => $user->school->name ?? '',
            'exam' => Exam::find($exam_id)->name ?? 'Unknown Exam',
            'type' => 'exam_wise_performance',
            'unit' => 'percentage',
            'maxValue' => 100,
            'performance' => $result
        ];
        return $this->success(['list' => $data]);
    }

    public function getSubjectWisePerformance(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $rules = [
            'id' => 'required|string',  // encrypted subject_id_exam_type
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            ValidationError($validator);
        }

        $studentId = request('request_envelope_id');
        try {
            [$subjectId, $exam_type] = explode('_', decrypt_string($request->id));
        } catch (\Exception $e) {
            NotFoundError('Invalid subject ID');
        }

        $class_id = request('request_class_id');
        $section_id = request('request_section_id');
        $school_id = request('request_school_id');
        $session_id = request('request_session_id');

        // Step 1: Get all exams for this subject
        $exams = DB::table('exam_schedule_subjects as ess')
            ->join('exam_schedules as es', 'es.id', '=', 'ess.exam_schedule_id')
            ->join('exams as e', 'e.id', '=', 'es.exam_id')
            ->where('es.school_id', $school_id)
            ->where('es.session_id', $session_id)
            ->where('ess.class_id', $class_id)
            ->where('ess.section_id', $section_id)
            ->where('ess.subject_id', $subjectId)
            ->where('ess.exam_type', $exam_type)
            ->where('ess.status', 1)
            ->select(
                'ess.id as ess_id',
                'es.id as schedule_id',
                'es.exam_id',
                'e.name as exam_name'
            )
            ->get();

        if ($exams->isEmpty()) {
            return $this->success([
                'list' => [
                    'schoolName' => $user->school->name ?? '',
                    'type' => 'subject_wise_performance',
                    'subject' => Subject::find($subjectId)->name ?? 'Unknown Subject',
                    'unit' => 'percentage',
                    'maxValue' => 100,
                    'performance' => []
                ]
            ]);
        }

        $examIds = $exams->pluck('exam_id')->toArray();
        $colors = $this->getUniqueColors($exams->count());

          $where = [
                'subject_id' => $subjectId,
                'exam_type' => $exam_type,
                'school_id' => $school_id,
                'class_id' => $class_id,
                'section_id' => $section_id,
                'session_id' => $session_id,
            ];

        $marks = DB::table('exam_marks')
            ->where('student_id', $studentId)
            ->whereIn('exam_id', $examIds)
            ->where($where)
            ->pluck('marks', 'exam_id');  // exam_id => marks

        $maxMarks = DB::table('exam_max_marks')
            ->where($where)
            ->whereIn('exam_id', $examIds)
            ->pluck('max_marks', 'exam_id');  // exam_id => max_marks

        // Step 3: Map exams to performance array
        $performance = $exams->map(function ($exam, $index) use ($marks, $maxMarks) {
            $marksVal = (float) ($marks[$exam->exam_id] ?? 0);
            $maxVal = (float) ($maxMarks[$exam->exam_id] ?? 0);

            $percentage = $maxVal ? round(($marksVal / $maxVal) * 100, 2) : 0;

            return [
                'exam' => $exam->exam_name,
                'value' => $percentage,
                'color' => $colors[$index] ?? sprintf('#%06X', mt_rand(0, 0xFFFFFF)),
            ];
        });
        // Step 3: Return structured response
        $data = [
            'schoolName' => $user->school->name ?? '',
            'type' => 'subject_wise_performance',
            'subject' => Subject::find($subjectId)->name ?? 'Unknown Subject',
            'unit' => 'percentage',
            'maxValue' => 100,
            'exam_type' => $exam_type,
            'subject' => $subjectId,
            'performance' => $performance
        ];
        return $this->success(['list' => $data]);
    }

    // Example color function
    private function getColorForPercentage($percentage)
    {
        if ($percentage >= 85)
            return '#4CAF50';  // green
        if ($percentage >= 70)
            return '#8D6E63';  // brown
        if ($percentage >= 50)
            return '#FBC02D';  // yellow
        return '#E53935';  // red
    }

    private function getUniqueColors(int $count): array
    {
        $colors = [];
        $existing = [];

        for ($i = 0; $i < $count; $i++) {
            do {
                $color = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
            } while (isset($existing[$color]));

            $colors[] = $color;
            $existing[$color] = true;
        }

        return $colors;
    }
}
