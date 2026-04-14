<?php

namespace App\Http\Controllers\School\Reports;

use App\Enums\ExamType;
use App\Enums\SubjectType;
use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\ExamScheduleSubject;
use App\Models\School;
use App\Models\StudentEnvelope;
use App\Models\Subject;
use App\Repositories\Backend\ClassRepository;
use App\Repositories\Backend\ExamRepository;
use App\Repositories\Backend\SubjectRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AdmitCardController extends Controller
{
    protected $ClassRepository;

    protected $SubjectRepository;

    protected $ExamRepository;

    public $data = [];

    public function __construct(
        ClassRepository $ClassRepository,
        SubjectRepository $SubjectRepository,
        ExamRepository $ExamRepository
    ) {
        $this->ClassRepository = $ClassRepository;
        $this->SubjectRepository = $SubjectRepository;
        $this->ExamRepository = $ExamRepository;

        $this->data['title'] = 'Admit Card';

        $this->data['headerelements'] = [
            'css' => ['css/select2.min.css'],
            'js' => ['js/select2.min.js', 'js/admit-card.js?v='.time()],
        ];
        $this->data['page_setting']['name'] = 'Admit Card';
        $this->data['page_setting']['breadcrumb'][] = [
            'title' => 'Exam Management',
            'url' => '#',
        ];
        $this->data['page_setting']['breadcrumb'][] = [
            'title' => 'Admit Card',
            'url' => route('admit-card.index'),
        ];
        $this->data['SubjectType'] = SubjectType::list();
        $this->data['ExamType'] = ExamType::list();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $school = session('school_id');
        $this->data['assign_class'] = getSchoolByClassSection($school);
        $this->data['assign_exam'] = $this->ExamRepository->findSchoolBy(
            $school
        );

        return view('school.admit-card.index', $this->data);
    }

    public function store(Request $request)
    {
        $q = StudentEnvelope::join(
            'students',
            'student_envelopes.student_id',
            'students.id'
        )
            ->select(
                'student_envelopes.id',
                'student_envelopes.student_id',
                'students.name',
                'students.photo',
                'students.father_name',
                'students.mother_name',
                'students.sr_no_auto_start',
                'student_envelopes.roll_no',
                'student_envelopes.class_id',
                'student_envelopes.school_id',
                'student_envelopes.section_id',
                'student_envelopes.session_id as admission_year'
            )
            ->where('students.registration_type', 'Admission');

        $studentIds = array_keys($request->students ?? []);

        $q->whereIn('student_envelopes.id', $studentIds);

        $schoolId = session('school_id');
        $sessionId = session('session_id');
        $q->where('student_envelopes.school_id', $schoolId);
        $q->where('student_envelopes.session_id', $sessionId);

        $students = $q->get();
        $students = $q->get()->map(function ($student) {
            $student->photo = resolveImageFull($student->photo);

            return $student;
        });

        $class_name = getSchoolByClassSectionName(
            $request->class_id,
            0,
            $schoolId
        );
        // ================= School (Common) =================
        School::$useImageUrl = true;
        $school = School::find(session('school_id'));

        $exam_id = $request->exam_id;
        // ================= Get ExamSchedules (date/time) =================
        // 1️⃣ Get exam schedules
        $examSchedules = ExamSchedule::where('exam_id', $exam_id)
            ->where('school_id', $schoolId)
            ->where('session_id', $sessionId)
            ->where('status', 1)

            ->get()
            ->keyBy('id');

        // 2️⃣ Get only schedule IDs
        $scheduleIds = $examSchedules->pluck('id');

        // 3️⃣ Get subjects that belong to these schedules
        $scheduleSubjects = ExamScheduleSubject::whereIn(
            'exam_schedule_id',
            $scheduleIds
        )
            ->whereIn('class_id', $students->pluck('class_id'))
            ->whereIn('section_id', $students->pluck('section_id'))
            ->where('status', 1)
            ->get();
        $subjectIds = $scheduleSubjects->pluck('subject_id')->unique();

        // ================= Subjects =================
        $subjects = Subject::whereIn('id', $subjectIds)->pluck('name', 'id'); // id => name

        $exam_name = Exam::where('id', $exam_id)->value('name') ?? 'N/A';

        $type = $request->type ?? 'new';
        $view = 'school.admit-card.new-card';
        if($type == 'old'){
        $view = 'school.admit-card.old-card';

        }
        $pdf = Pdf::loadView(
            $view,
            compact(
                'students',
                'school',
                'scheduleSubjects',
                'examSchedules',
                'subjects',
                'class_name',
                'exam_name'
            )
        )->setPaper('A4', 'portrait');

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="permission-cards.pdf"',
        ]);
    }

    public function classOptional(Request $request)
    {
        $class_id = request()->query('class_id');
        $section_id = request()->query('section_id');
        $exam_id = request()->query('exam_id');
        $schoolId = session('school_id');
        $sessionId = session('session_id');

        $q = StudentEnvelope::with('feeAssignments', 'feeCollections')
            ->join('students', 'student_envelopes.student_id', 'students.id')
            ->select(
                'student_envelopes.id',
                'student_envelopes.student_id',
                'students.name',
                'students.father_name',
                'students.sr_no_auto_start',
                'students.mother_name',
                'student_envelopes.class_id',
                'student_envelopes.school_id',
                'student_envelopes.section_id',
                'student_envelopes.session_id as admission_year'
            )
            ->where('student_envelopes.school_id', $schoolId)
            ->where('student_envelopes.session_id', $sessionId)
            ->where('students.registration_type', 'Admission');

        $q->where('student_envelopes.class_id', $class_id);
        $q->where('student_envelopes.section_id', $section_id);

        $this->data['students'] = $q->get();

        $this->data['exam_id'] = $exam_id;
        $this->data['section_id'] = $section_id;
        $this->data['class_id'] = $class_id;

        return view('school.admit-card.maping', $this->data);
    }

    public function students(Request $request)
    {
        DB::beginTransaction();

        try {
            $classId = $request->class_id;
            $exam_id = $request->exam_id;
            $section_id = $request->section_id;
            $students = $request->students ?? [];
            $schoolId = session('school_id');
            $sessionId = session('session_id');

            $q = StudentEnvelope::join(
                'students',
                'student_envelopes.student_id',
                'students.id'
            )
                ->select(
                    'student_envelopes.id',
                    'student_envelopes.student_id',
                    'students.name',
                    'students.father_name',
                    'students.sr_no_auto_start',
                    'students.mother_name',
                    'student_envelopes.class_id',
                    'student_envelopes.school_id',
                    'student_envelopes.section_id',
                    'student_envelopes.session_id as admission_year'
                )
                ->where('students.registration_type', 'Admission');

            $studentsData = $q
                ->whereIn('student_envelopes.id', $students)
                ->get();

            return response()->json([
                'status' => false,
                'message' => 'Student subjects saved & locked successfully',
                'studentsData' => $studentsData,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(
                [
                    'status' => false,
                    'message' => 'Something went wrong',
                    'error' => $e->getMessage(),
                ],
                500
            );
        }
    }
}
