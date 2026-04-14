<?php

namespace App\Http\Controllers\School;

use App\Enums\ExamType;
use App\Enums\SubjectType;
use App\Http\Controllers\Controller;
use App\Http\Requests\School\SubjectStoreRequest;
use App\Http\Requests\School\SubjectUpdateRequest;
use App\Models\StudentEnvelope;
use App\Models\StudentSubject;
use App\Models\SubjectAssignClass;
use App\Repositories\Backend\ClassRepository;
use App\Repositories\Backend\SubjectRepository;
use DB;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    protected $ClassRepository;

    protected $SubjectRepository;

    public $data = [];

    public function __construct(ClassRepository $ClassRepository, SubjectRepository $SubjectRepository)
    {
        $this->ClassRepository = $ClassRepository;
        $this->SubjectRepository = $SubjectRepository;
        $this->data['title'] = 'Subject Assign Class';

        $this->data['headerelements'] = ['css' => ['css/select2.min.css'], 'js' => ['js/select2.min.js', 'js/subject-school.js?v='.time(),

        ], ];
        $this->data['page_setting']['name'] = 'Subject Assign Class';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Subject', 'url' => route('subjects.index')];
        $this->data['SubjectType'] = SubjectType::list();
        $this->data['ExamType'] = ExamType::list();

    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $school = session('school_id');

        if ($request->ajax()) {
            $subject_id_filter = request('subject_id_filter');
            $class_id_filter = request('class_id_filter');
            $assignments = SubjectAssignClass::select('subject_id', 'type', 'exam_type', DB::raw('GROUP_CONCAT(class_id) as class_ids') // comma separated class_ids

            )->when($subject_id_filter, function ($query) use ($subject_id_filter) {
                $query->where('subject_id', $subject_id_filter);
            })->when($class_id_filter, function ($query) use ($class_id_filter) {
                $query->where('class_id', $class_id_filter);
            })
            ->where('school_id', session('school_id'))
            ->groupBy('subject_id', 'type', 'exam_type')
                ->orderBy('subject_id')
                ->get();
                
            return datatables()
                ->of($assignments)->addIndexColumn()
                ->addColumn('subject', fn ($row) => $row
                    ->subject?->name)
                ->addColumn('class', function ($row) {
                        // Convert class_ids string to array and get names
                        $classIds = explode(',', $row->class_ids);
                        $classes = \App\Models\Classes::whereIn('id', $classIds)->pluck('name')
                            ->toArray();

                        return implode(', ', $classes);
                    })->addColumn('exam_type', function ($row) {
                        return ExamType::from($row->exam_type)
                            ->label();
                    })->addColumn('type', function ($row) {
                        return SubjectType::from($row->type)
                            ->label();
                    })->addColumn('action', function ($row) {
                        $url = route('subjects.edit', $row->subject_id).'?type='.$row->type.'&exam_type='.$row->exam_type.'&class_ids='.$row->class_ids;
                        $edit = '<button type="button" data-ajax-url="'.$url.'" class="btn btn-info btn-sm open-modal" data-module="subjects" data-id="'.$row->subject_id.'">
    <i class="fas fa-edit"></i>
</button>';

                        return $edit;
                        // return '<a href="'.route('subjects.edit', $row->id).'" class="btn btn-sm btn-primary">Edit</a>';

                    })->rawColumns(['action'])
                ->make(true);
        }
        // print_r($school);die;
        $this->data['assign_class'] = getSchoolByClassSection($school);
        $this->data['assign_subject'] = $this
            ->SubjectRepository
            ->findSchoolBy($school);
        $this->data['assign_subject_get'] = $this
            ->SubjectRepository
            ->getSubjectToClass($school);

        return view('school.subject.index', $this->data);
    }

    public function store(SubjectStoreRequest $request)
    {
        $db = $this
            ->SubjectRepository
            ->setSubjectToClass($request, session('school_id'));

        return response()->json($db);
    }

    public function update(SubjectUpdateRequest $request)
    {
        $subjectId = $request->subject_id;
        $schoolId = $request->school_id;
        $type = $request->type;
        $examType = $request->exam_type;
        
        SubjectAssignClass::where('subject_id', $subjectId)->where('school_id', $schoolId)->where('type', $type)->where('exam_type', $examType)->delete();

        $insertData = [];
        foreach ($request->class_id as $classId) {
            $insertData[] = ['subject_id' => $subjectId, 'school_id' => $schoolId, 'class_id' => $classId, 'type' => $type, 'exam_type' => $examType, 'created_at' => now(), 'updated_at' => now()];
        }

        SubjectAssignClass::insert($insertData);

        return response()->json(['status' => true, 'message' => 'Subject assignment updated successfully.']);

    }

    public function create(Request $request)
    {
        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        $this->data['assign_subject'] = $this
            ->SubjectRepository
            ->findBy();

        return view('school.subject.form', $this->data);
    }

    public function edit(Request $request, $id)
    {
        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        $this->data['assign_subject'] = $this
            ->SubjectRepository
            ->findBy();
        $request->merge(['subject_id' => $id]);

        return view('school.subject.form', $this->data);
    }

    public function classOptional(Request $request)
    {
        $class_id = request()->query('class_id');
        $schoolId = session('school_id');
        $sessionId = session('session_id');
        $assignments = SubjectAssignClass::where('class_id', $class_id)->where('type', 2)
            ->get();

        $q = StudentEnvelope::with('feeAssignments', 'feeCollections','section','classes.classes')->join('students', 'student_envelopes.student_id', 'students.id')
            ->select('student_envelopes.id', 'student_envelopes.student_id', 'students.name', 'students.father_name', 'students.sr_no_auto_start', 'students.mother_name', 'student_envelopes.class_id', 'student_envelopes.school_id', 'student_envelopes.section_id', 'student_envelopes.session_id as admission_year')
            ->where('student_envelopes.school_id',$schoolId)
            ->where('student_envelopes.session_id', $sessionId)
            ->where('students.registration_type', 'Admission');

        $q->where('student_envelopes.class_id', $class_id)->orderBy('student_envelopes.section_id','asc')->orderBy('students.name','asc');

        $this->data['assign_class'] = getSchoolByClassSection($schoolId);
        $this->data['assign_subject'] = $assignments;
        $this->data['students'] = $q->get();
        $this->data['class_id'] = $class_id;

        // print_r($this->data['students']->toArray());die;

        $this->data['selected_records'] = StudentSubject::where('school_id', $schoolId)->where('session_id', $sessionId)->where('class_id', $class_id)->get();

        return view('school.subject.maping', $this->data);
    }

    public function students(Request $request)
    {
        DB::beginTransaction();

        try {
            $classId = $request->class_id;
            $schoolId = session('school_id');
            $sessionId = session('session_id');

            StudentSubject::where('school_id', $schoolId)->where('session_id', $sessionId)->where('class_id', $classId)->delete();

            $assign = $request->assign ?? [];

            foreach ($assign as $subjectId => $students) {
                foreach ($students as $studentId => $value) {
                    StudentSubject::create(['school_id' => $schoolId, 'session_id' => $sessionId, 'class_id' => $classId, 'student_id' => $studentId, 'subject_id' => $subjectId, 'is_locked' => 1, 'created_by' => authUserId()]);
                }
            }

            DB::commit();

            return response()->json(['status' => true, 'message' => 'Student subjects saved & locked successfully']);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['status' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }
}
