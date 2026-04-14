<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Models\{StudentEnvelope, Student};
use App\Repositories\Backend\ExamRepository;
use App\Repositories\Backend\SubjectRepository;
use App\Repositories\School\ExamMaxMarksRepository;
use App\Repositories\School\ExamScheduleRepository;
use Illuminate\Http\Request;

class ExamMarkController extends Controller
{
    protected $ExamScheduleRepository;

    protected $ExamMaxMarksRepository;

    protected $SubjectRepository;

    protected $ExamRepository;

    public $data = [];

    public function __construct(ExamScheduleRepository $ExamScheduleRepository, ExamMaxMarksRepository $ExamMaxMarksRepository, SubjectRepository $SubjectRepository, ExamRepository $ExamRepository)
    {
        $this->ExamScheduleRepository = $ExamScheduleRepository;
        $this->ExamMaxMarksRepository = $ExamMaxMarksRepository;
        $this->SubjectRepository = $SubjectRepository;
        $this->ExamRepository = $ExamRepository;
        $this->data['title'] = 'Exam Marks';
        $this->data['headerelements'] = [];
        $this->data['headerelements'] = ['css' => [
            'css/select2.min.css',
        ], 'js' => ['js/select2.min.js', 'js/exam-max-marks.js', 'js/common-filter.js']];

        $this->data['page_setting']['name'] = 'Exam Marks';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Exam Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Exam Marks', 'url' => route('exam-marks.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $school = getSchoolId();

        $this->data['assign_class'] = getSchoolByClassSection($school);

        return view('school.exam-marks.index', $this->data);
    }

    // Store a newly created city
    public function ajax(Request $request)
    {
        $schoolId = session('school_id');
        $class_id = request()->input('class_id');
        $section_id = request()->input('section_id');
        $exam_id = request()->input('exam_id');
        $subject_id = request()->input('subject_id');
        $subject_type = request()->input('subject_type');

        // $this->data = [];
        // $this->data['assign_class'] = getSchoolByClassSection($schoolId);
        Student::$useImageUrl = true;
        $q = StudentEnvelope::join(
            'students',
            'student_envelopes.student_id',
            'students.id'
        )
            ->select(
                'student_envelopes.id',
                'student_envelopes.student_id',
                'students.name',
                'student_envelopes.roll_no',
                'students.photo',
                'students.father_name',
                'students.mother_name',
                'students.sr_no_auto_start',
                'student_envelopes.class_id',
                'student_envelopes.school_id',
                'student_envelopes.section_id',
                'student_envelopes.session_id as admission_year'
            )
            ->where('students.registration_type', 'Admission');

        $sessionId = session('session_id');
        $q->where('student_envelopes.school_id', $schoolId);
        $q->where('student_envelopes.session_id', $sessionId);

        $q->where('student_envelopes.class_id', $class_id);
        $q->where('student_envelopes.section_id', $section_id);

        $students = $q->get();

        $filter = ['exam_type' => $subject_type, 'class_id' => $class_id, 'section_id' => $section_id, 'subject_id' => $subject_id, 'exam_id' => $exam_id];
        $max_marks_assign = $this->ExamMaxMarksRepository->getMarks($filter)->first();
        $max_marks = $max_marks_assign->max_marks ?? 0;

        $assignedRaw = $this->ExamMaxMarksRepository->getStudentMarks($filter);

        // Make collection keyed by student_id
        $assigned = $assignedRaw->keyBy('student_id');

        $html = view('school.exam-marks.form-edit', compact('students', 'max_marks', 'assigned'))->render();

        return response()->json(['status' => true, 'is_show' => count($students) > 0, 'data' => $html, 'max_marks' => $max_marks]);
    }

    public function edit(Request $request, $id)
    {
        $school = getSchoolId();

        $this->data['assign_class'] = getSchoolByClassSection($school);
        $this->data['id'] = $id;
        $this->data['row'] = $this->ExamMaxMarksRepository->getMarks(['id' => $id])->first();

        return view('school.exam-max-marks.form', $this->data);
    }

    public function update(Request $request, $id)
    {
        $db = $this->ExamMaxMarksRepository->update($request, $id);

        return response()->json($db);
    }

    // Store a newly created city
    public function store(Request $request)
    {
        $db = $this->ExamMaxMarksRepository->storeMax($request);

        return response()->json($db);
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->ExamMaxMarksRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Exam max marks status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->ExamMaxMarksRepository->delete($id)) {
            return response()->json(['status' => true, 'msg' => 'Exam schedule deleted successfully!']);
        }

        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    public function getExamsByClass(Request $request)
    {
        $filter = ['class_id' => $request->query('class_id'), 'section_id' => $request->query('section_id')];
        $data = $this->ExamScheduleRepository->getExamSchedules($filter, 'by_class');

        return response()->json(['status' => true, 'data' => $data]);
    }

    public function getExamsBySubject(Request $request)
    {
        $id = $request->query('id');
        $is_subject = $request->query('is_subject') ?? false;
        $filter = ['class_id' => $request->query('class_id'), 'exam_id' => $request->query('exam_id'), 'section_id' => $request->query('section_id'), 'id' => $id];
        $subjects = $this->ExamScheduleRepository->getExamSchedules($filter, 'get_subject');

        if ($is_subject) {
            return response()->json(['status' => true, 'data' => $subjects]);
        }

        $getMarks = $this->ExamMaxMarksRepository->getMarks($filter);
        if ($id) {
            $getMarks = collect([$getMarks->first()]);
        }
        $marksBySubject = $getMarks->keyBy(function ($item) {
            return $item->subject_id . '_' . $item->exam_type;
        });

        $html = view('school.exam-max-marks.form-table', compact('subjects', 'marksBySubject', 'id'))->render();

        return response()->json(['status' => true, 'is_show' => count($subjects) > 0, 'data' => $html, 'getMarks' => $getMarks, 'is_subject' => $is_subject]);
    }
}
