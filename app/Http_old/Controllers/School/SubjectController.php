<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Repositories\Backend\{ClassRepository,SubjectRepository};
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    protected $ClassRepository;
    protected $SubjectRepository;
    public $data = [];

    public function __construct(ClassRepository $ClassRepository,SubjectRepository $SubjectRepository)
    {
        $this->ClassRepository = $ClassRepository;
        $this->SubjectRepository = $SubjectRepository;
        $this->data['title'] = 'Subject Assign Class';
        $this->data['headerelements'] =['js' => array(
                'js/subject.js?v='.time(),
            )];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $school_id = 0;

        if ($user) {
            if ($user->role_id == 2) {
                $school_id = $user->school ? $user->school->id : 0;
            } else if ($user->role_id > 2) {
                $school_id = $user->teacher ? $user->teacher->school_id : 0;
            }
        }

        $school =  $school_id;
        // print_r($school);die;
        $this->data['assign_class'] =getSchoolByClassSection($school);
        $this->data['assign_subject'] = $this->SubjectRepository->findSchoolBy($school);
        $this->data['assign_subject_get'] = $this->SubjectRepository->getSubjectToClass($school);

        return view('school.subject.index', $this->data);
    }


    public function store(Request $request)
    {
        $db = $this->SubjectRepository->setSubjectToClass($request,session('school_id'));
        return response()->json($db);
    }



}
