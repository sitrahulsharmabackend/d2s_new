<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\TeacherRequest;
use App\Repositories\Backend\{ClassRepository, SchoolRepository, SubjectRepository};
use App\Repositories\School\TeacherRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class TeacherController extends Controller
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
        $this->data['title'] = 'Teacher';
        $this->data['headerelements'] = array(
            'css' => ['css/select2.min.css'],
            'js' => array('js/select2.min.js',
                'js/teacher.js?v=' . time())
        );
        $this->data['schoolRoleData'] = $this->TeacherRepository->schoolRoleData();
         $this->data['page_setting']['name'] = 'Teacher';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Teacher Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Teacher', 'url' => route('teacher.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // print_r(hasStaffPermission('student','add'));die;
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
                ->addColumn('password', function ($row) {
                    return substr($row->email, 0, 4) . substr($row->contact, -4);
                })
                ->addColumn('status', function ($row) {
                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('teacher.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
                })
                ->addColumn('action', function ($row) {

                          $edit= '<button type="button" data-module="teacher" class="btn btn-info btn-sm open-modal" data-id="'.$row->id .'">
    <i class="fas fa-edit"></i>
</button>';
                    $delete = '<form action="' . route('teacher.destroy', $row->id) . '" method="POST" style="display:inline;">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                        </form>';
                    return $edit . ' ' . $delete;
                })
                ->rawColumns(['status', 'action'])  // Let HTML render properly
                ->make(true);
        }

        return view('school.teacher.index', $this->data);
    }

    function create()
    {
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['SchoolData'] = $this->SchoolRepository->find(session('school_id'));
        $this->data['SubjectData'] = $this->SubjectRepository->findSchoolBy(session('school_id'));
        $this->data['code'] = $this->data['SchoolData']->code;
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
        $this->data['code'] = $this->data['SchoolData']->code;
        return view('school.teacher.form', $this->data);
    }

    // Update an existing school
    public function update(TeacherRequest $request, $id)
    {
        $db = $this->TeacherRepository->update($id, $request);
       if ($db) {
            return response()->json(['status' => true, 'message' => 'Teacher updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'message' => 'Something went wrong.']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->TeacherRepository->delete($id)) {
            return redirect()->route('teacher.index')->with('success', 'Teacher deleted successfully!');
        }
    }
}
