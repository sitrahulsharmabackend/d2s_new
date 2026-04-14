<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\TeacherRequest;
use App\Repositories\Backend\{ClassRepository, SchoolRepository, SubjectRepository};
use App\Repositories\School\TeacherRepository;
use Carbon\Carbon;
use App\Models\StaffPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class StaffController extends Controller
{
    protected $ClassRepository;
    protected $TeacherRepository;
    protected $SchoolRepository;
    private $SubjectRepository;
    public $data = [];

    public function __construct(TeacherRepository $TeacherRepository, ClassRepository $ClassRepository, SchoolRepository $SchoolRepository, SubjectRepository $SubjectRepository)
    {
        $this->ClassRepository = $ClassRepository;
        $this->TeacherRepository = $TeacherRepository;
        $this->SchoolRepository = $SchoolRepository;
        $this->SubjectRepository = $SubjectRepository;
        $this->data['title'] = 'Staff';
        $this->data['headerelements'] = array(
            'css' => ['css/select2.min.css'],
            'js' => array('js/select2.min.js',
                'js/staff.js?v=' . time())
        );
        $this->data['schoolRoleData'] = $this->TeacherRepository->schoolRoleData();
         $this->data['page_setting']['name'] = 'Staff';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Staff Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Staff', 'url' => route('staff.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $query = $this->TeacherRepository->dataTable($request);
            return DataTables::of($query)
                ->addIndexColumn()  // Automatically adds DT_RowIndex
                ->addColumn('first_name', function ($row) {
                    return $row->first_name . ($row->last_name ? ' ' . $row->last_name : '');
                })
                ->addColumn('role', function ($row) {
                    return $row->users?->role?->name;
                })
                ->addColumn('action', function ($row) {

                          $edit= '<button type="button" data-module="staff" class="btn btn-info btn-sm open-modal" data-id="'.$row->id .'">
    Assign
</button>';
                    
                    return $edit ;
                })
                ->rawColumns(['status', 'action'])  // Let HTML render properly
                ->make(true);
        }

        return view('school.staff.index', $this->data);
    }

    function create()
    {
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['SchoolData'] = $this->SchoolRepository->find(session('school_id'));
        $this->data['SubjectData'] = $this->SubjectRepository->findSchoolBy(session('school_id'));
        return view('school.teacher.form', $this->data);
    }

    // Store a newly created
    public function store(TeacherRequest $request)
    {
        // print_r($request->all());die;
        $db = $this->TeacherRepository->create($request);
if ($db) {
            return response()->json(['status' => true, 'message' => 'Teacher added successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'message' => 'Something went wrong.']);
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
        if ($db) {
            return response()->json(['status' => true, 'message' => 'Teacher status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'message' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit teacher';
        $this->data['teacher'] = $this->TeacherRepository->find($id);
        $this->data['row'] = $this->data['teacher'];
        // print_r($this->data['teacher']);die;
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['SchoolData'] = $this->SchoolRepository->find(session('school_id'));
        $this->data['SubjectData'] = $this->SubjectRepository->findSchoolBy(session('school_id'));
        $this->data['menuChildren'] = config('master.menuChildren');

        $permissions = StaffPermission::where([
            'staff_id' => $this->data['teacher']->user_id,
            'school_id' => getSessionId()
        ])->get();

        $permissionData = [];

        foreach($permissions as $p){

            $permissionData[$p->type][$p->page] = [
                'access' => json_decode($p->access,true) ?? [],
                'class' => json_decode($p->class_id,true) ?? [],
                'other' => $p->other
            ];

        }


        $this->data['permissionData'] = $permissionData;


        // print_r($this->data['menuChildren']);die;
        return view('school.staff.form', $this->data);
    }

    // Update an existing school
    public function update(Request $request, $id)
    {
        // print_r($request->all());die;
        $staffId  = $request->id;
        $schoolId = getSessionId();

        // Purane delete
        StaffPermission::where([
            'staff_id'  => $staffId,
            'school_id' => $schoolId
        ])->delete();

        $permissions = $request->permission ?? [];

        // foreach ($permissions as $management => $pages) {

        //     foreach ($pages as $page => $data) {

        //         // Skip agar access hi nahi hai
        //         if (empty($data['access'])) {
        //             continue;
        //         }

        //         $classIds = null;
        //         if (!empty($data['class']) && is_array($data['class'])) {
        //             $classIds = json_encode($data['class']);
        //         }

        //         StaffPermission::create([
        //             'staff_id'   => $staffId,
        //             'school_id'  => $schoolId,
        //             'type'       => $management,
        //             'page'       => $page,
        //             'access'     => json_encode($data['access']),
        //             'class_id'   => $classIds,
        //             'other'      => $data['other'] ?? null,
        //         ]);
        //     }
        // }
        foreach ($permissions as $management => $pages) {

    foreach ($pages as $page => $data) {

        if (empty($data['access'])) {
            continue;
        }

        $classIds = null;
        if (!empty($data['class']) && is_array($data['class'])) {
            $classIds = json_encode($data['class']);
        }

        // ✅ main logic
        $finalAccess = $data['access'];

        if (in_array('view', $data['access'])) {
            $finalAccess = ['view','add','edit','delete'];
        }

        StaffPermission::create([
            'staff_id'   => $staffId,
            'school_id'  => $schoolId,
            'type'       => $management,
            'page'       => $page,
            'access'     => json_encode($finalAccess),
            'class_id'   => $classIds,
            'other'      => $data['other'] ?? null,
        ]);
    }
}

        return response()->json([
            'status'  => true,
            'message' => 'Permission updated successfully!'
        ]);
    }

    public function getPageList(Request $request)
    {
        $menuChildren = config('master.menuChildren');

        $option = $request->management ? $menuChildren[strtolower($request->management)] : [];

        return response()->json(['data'=>$option, 'class'=> getSchoolByClassSection(session('school_id'))]);
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->TeacherRepository->delete($id)) {
            return redirect()->route('teacher.index')->with('success', 'Teacher deleted successfully!');
        }
    }
}
