<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Repositories\Backend\{ClassRepository,SchoolRepository,SubjectRepository};
use App\Http\Requests\School\TeacherRequest;
use App\Repositories\School\TeacherRepository;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    protected $ClassRepository;
    protected $TeacherRepository;
    protected $SchoolRepository;
    private $SubjectRepository;
    public $data = [];

    public function __construct(TeacherRepository $TeacherRepository,ClassRepository $ClassRepository,SchoolRepository $SchoolRepository,SubjectRepository $SubjectRepository)
    {
        $this->ClassRepository = $ClassRepository;
        $this->TeacherRepository = $TeacherRepository;
        $this->SchoolRepository = $SchoolRepository;
        $this->SubjectRepository = $SubjectRepository;
        $this->data['title'] = 'Teacher';
        $this->data['headerelements'] = array(
        );
        $this->data['schoolRoleData']=$this->TeacherRepository->schoolRoleData();
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $Teacher = $this->TeacherRepository->dataTable($request);
            $totalRecords = $this->TeacherRepository->allcount();
                        $index = $request->start +1;

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $Teacher->get()->map(function ($Teacher) use (&$index) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if($Teacher->status == 1)
                    {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $index++,
                        'first_name' => $Teacher->first_name.($Teacher->last_name ? ' '.$Teacher->last_name :''),
                        'email' => $Teacher->email,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$Teacher->id.'" data-action="'.route('teacher.status').'"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'created_at' => Carbon::parse($Teacher->created_at)->format('d-M-Y h:i A'),
                        'action' => '<a href="'.route('teacher.edit',$Teacher->id).'#create" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('teacher.destroy', $Teacher->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);

        }
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['SchoolData'] = $this->SchoolRepository->find(session('school_id'));
        $this->data['SubjectData'] = $this->SubjectRepository->findSchoolBy(session('school_id'));

        return view('school.teacher.index', $this->data);
    }

    // Store a newly created
    public function store(TeacherRequest $request)
    {
        // print_r($request->all());die;
        $db = $this->TeacherRepository->create($request);

        if($db)
        {
            return redirect()->route('teacher.index')->with('success', 'Teacher added successfully!');
        }else{
           return redirect()->route('teacher.index')->with('error', 'Something went wrong!');
        }
    }

    // // Show details of a single school
    public function show(Teacher $teacher)
    {
        return view('school.teacher.index', compact('teacher'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->TeacherRepository->updateStatus($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'Teacher status updated successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit teacher';
        $this->data['teacher'] = $this->TeacherRepository->find($id);
        // print_r($this->data['teacher']);die;
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['SchoolData'] = $this->SchoolRepository->find(session('school_id'));
        $this->data['SubjectData'] = $this->SubjectRepository->findSchoolBy(session('school_id'));
        return view('school.teacher.index', $this->data);
    }

    // Update an existing school
    public function update(TeacherRequest $request, $id)
    {
        $db = $this->TeacherRepository->update($id,$request);
        if($db)
        {
            return redirect()->route('teacher.index')->with('success', 'Teacher updated successfully!');
        }else{
            return redirect()->route('teacher.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->TeacherRepository->delete($id))
        {
            return redirect()->route('teacher.index')->with('success', 'Teacher deleted successfully!');
        }
    }
}
