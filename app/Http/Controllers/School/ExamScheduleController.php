<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\StoreExamScheduleRequest;
use App\Repositories\Backend\{SubjectRepository, ExamRepository};
use App\Repositories\School\{ExamScheduleRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExamScheduleController extends Controller
{
    protected $ExamScheduleRepository;
    protected $SubjectRepository;
    protected $ExamRepository;
    public $data = [];

    public function __construct(ExamScheduleRepository $ExamScheduleRepository, SubjectRepository $SubjectRepository, ExamRepository $ExamRepository)
    {
        $this->ExamScheduleRepository = $ExamScheduleRepository;
        $this->SubjectRepository = $SubjectRepository;
        $this->ExamRepository = $ExamRepository;
        $this->data['title'] = 'Exam Schedule';
        $this->data['headerelements'] = [];
        $this->data['headerelements'] = ['css' => array(
            'css/select2.min.css',
        ), 'js' => ['js/select2.min.js', 'js/exam-schedule.js']];

        $this->data['page_setting']['name'] = 'Exam Schedule';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Exam Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Exam Schedule', 'url' => route('exam-schedule.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->ExamScheduleRepository->dataTable($request);
        }

        $school = getSchoolId();

        $this->data['assign_class'] = getSchoolByClassSection($school);
        $this->data['assign_exam'] = $this->ExamRepository->findSchoolBy($school);


        return view('school.exam-schedule.index', $this->data);
    }

    // Store a newly created city
    public function create()
    {
        $school = getSchoolId();

        $this->data['assign_class'] = getSchoolByClassSection($school);
        $this->data['assign_exam'] = $this->ExamRepository->findSchoolBy($school);
        $this->data['assign_subject'] = $this->SubjectRepository->findSchoolBy($school);
        $this->data['exam_type'] = $this->ExamScheduleRepository->getExamAllType();
        return view('school.exam-schedule.form', $this->data);
    }

    // Store a newly created city
    public function store(StoreExamScheduleRequest $request)
    {
        $db = $this->ExamScheduleRepository->store($request);
        return response()->json($db);
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->ExamScheduleRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Exam schedule status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->ExamScheduleRepository->delete($id)) {
            return response()->json(['status' => true, 'msg' => 'Exam schedule deleted successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }
}
