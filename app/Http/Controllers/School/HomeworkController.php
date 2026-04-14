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
        $this->data['headerelements'] =[
            'css'=>['css/select2.min.css'],
            'js' => array('js/select2.min.js',
                'js/homework.js',
            )];
            $this->data['page_setting']['name'] = 'Homework';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Teacher Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Homework', 'url' => route('homework.index')];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {   
        // $this->data['Class'] = getSchoolByClassSection(session('school_id'));

        $school =session('school_id');
        $allowed = getAllowedClasses('class', 'homework');

        $classes = getSchoolByClassSection(session('school_id'));

        if (!$allowed['is_all'] && !empty($allowed['raw'])) {

            $classes = array_filter($classes, function ($c) use ($allowed) {
                return in_array($c['class_section_id'], $allowed['raw']);
            });
        }

        
        $this->data['assign_class'] = $classes;
        // $this->data['assign_class'] =getSchoolByClassSection($school);
        return view('school.homework.index', $this->data);
    }

    public function store(Request $request)
    {
        $db = $this->HomeworkRepository->setHomeworkToClass($request);
         return response()->json($db);

    }

    public function getSubjects(Request $request)
    {
        $data = [];
        $classSection = $request->Class;
        list($class_id, $section_id) = explode('_', $classSection);
        $data['school_id'] = session('school_id');
        $data['class_id'] = $class_id;
        $data['section_id'] = $section_id;

        $db = $this->HomeworkRepository->getHomeworkByClass($data,$request->Date);
        // $db = $this->SubjectRepository->getSubjectToClass(session('school_id'),$class_id,$section_id);
        return response()->json(['status'=>true,'data'=>$db,'section_id'=>$section_id]);
    }

}
