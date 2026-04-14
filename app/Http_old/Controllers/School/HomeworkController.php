<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Repositories\School\HomeworkRepository;
use App\Repositories\Backend\SubjectRepository;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class HomeworkController extends Controller
{
    protected $ClassRepository;
    protected $FeesRepository;
    protected $SectionRepository;
    protected $InstallmentRepository;
    protected $SessionRepository;
    public $data = [];

    public function __construct(HomeworkRepository $HomeworkRepository,SubjectRepository $SubjectRepository)
    {
        $this->HomeworkRepository = $HomeworkRepository;
        $this->SubjectRepository = $SubjectRepository;
        $this->data['title'] = 'Homework Management';
        $this->data['headerelements'] =['js' => array(
                'js/homework.js',
            )];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $school =session('school_id');
        $this->data['assign_class'] =getSchoolByClassSection($school);
        return view('school.homework.index', $this->data);
    }

    public function store(Request $request)
    {
        $db = $this->HomeworkRepository->setHomeworkToClass($request);
         return response()->json($db);

    }

    public function getSubjects(Request $request)
    {
        $classSection = $request->Class;
        list($class_id, $section_id) = explode('_', $classSection);
        $db = $this->SubjectRepository->getSubjectToClass(session('school_id'),$class_id,$section_id);
        return response()->json(['status'=>true,'data'=>$db]);
    }

}
