<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\BusRequest;
use App\Repositories\School\BusRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;


class BusController extends Controller
{
    protected $BusRepository;
    public $data = [];

    public function __construct(BusRepository $BusRepository)
    {
        $this->BusRepository = $BusRepository;
        $this->data['title'] = 'Bus';

        $this->data['headerelements'] =  ['css' => array(
            'css/select2.min.css',
        ), 'js' => ['js/select2.min.js', 'js/bus.js?v='.time()]]; 

         $this->data['page_setting']['name'] = 'Bus';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Bus', 'url' => route('bus.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->BusRepository->dataTable($request);
             return DataTables::of($query)
            ->addIndexColumn()
           ->addColumn('status', function ($row) {
                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('bus.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
                })
            ->editColumn('class_name', function ($class) {
                return $class->class_name ?: '-';
            })
            ->addColumn('action', function ($class) {
                $editForm = '<button type="button" class="btn btn-info btn-sm open-bus-modal" data-id="'.$class->id .'">
    <i class="fas fa-edit"></i>
</button>';

                 $assign = '<a href="'.route('assign.student', $class->id).'" class="btn btn-success btn-sm" data-id="'.$class->id .'">
    <i class="fas fa-user"></i>
</a>';
                $deleteForm = '<form action="'.route('bus.destroy', $class->id).'" method="POST" style="display:inline;">'
                    .csrf_field().method_field("DELETE").'
                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                </form>';
                return $editForm .' '. $assign .' '. $deleteForm;
            })
            ->rawColumns(['status', 'action'])
            ->make(true);

        }
        $this->data['BusData'] = $this->BusRepository->findWhere(['school_id' => session('school_id'), 'status' => 1])->select('id', 'name', 'capacity');

        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        return view('school.bus.index', $this->data);
    }


    public function create()
    {
        return view('school.bus.form');
    }

    public function assigntToBusFom($id)
    {
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['id'] = $id;
        return view('school.bus.assign-modal',$this->data);
    }

    // Store a newly created
    public function store(BusRequest $request)
    {
        $db = $this->BusRepository->create($request);

       if ($db) {
            return response()->json(['status' => true, 'msg' => 'Bus added successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // // Show details of a single school
    public function show(Bus $bus)
    {
        return view('school.bus.index', compact('bus'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->BusRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Bus status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['BusData'] = $this->BusRepository->findWhere(['school_id' => session('school_id'), 'status' => 1])->select('id', 'name', 'capacity');
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit bus';
        $this->data['row'] = $this->BusRepository->find($id);
        return view('school.bus.form', $this->data);
    }

    // Update an existing school
    public function update(BusRequest $request, $id)
    {
        $db = $this->BusRepository->update($id, $request);
       if ($db) {
            return response()->json(['status' => true, 'msg' => 'Bus updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->BusRepository->delete($id)) {
            return redirect()->route('bus.index')->with('success', 'Bus deleted successfully!');
        }
    }

    public function assign(Request $request)
    {
        $validated = $request->validate([
            'bus' => 'required|exists:buses,id',
            'class' => 'required',
            'student' => 'required|array|min:1',
            'student.*' => 'exists:students,id',
        ]);

        try {
            $db = $this->BusRepository->assign($request);
            if ($db) {
                return redirect()->back()->with('success', 'Bus assigned successfully!');
            } else {
                return redirect()->back()->with('error', 'Something went wrong while assigning the bus.');
            }
        } catch (\Exception $e) {
            // Handle any exceptions
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    public function classByStudent(Request $request)
    {
        $db = $this->BusRepository->getClassByStudent($request);
        return response()->json($db);
    }


    public function fetchStudent(Request $request)
    {
        return $this->BusRepository->fetchStudent($request);
        // return response()->json($db);
    }

    public function assigntToStudent(Request $request,$id)
    {
        if ($request->ajax()) {
            $query = $this->BusRepository->dataTableForStudent($request, $id);
            return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('action', function ($class) {
                $deleteForm = '<form action="'.route('assign-student.destroy', $class->id).'" method="POST" style="display:inline;">'
                    .csrf_field().method_field("GET").'
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure you want to delete this record?\')"><i class="fas fa-trash-alt"></i></button>
                </form>';
                return $deleteForm;
            })
            ->rawColumns([ 'action'])
            ->make(true);
        }

        $row = $this->BusRepository->find($id);
        $this->data['BusData'] = $this->BusRepository->findWhere(['school_id' => session('school_id'), 'status' => 1])->select('id', 'name', 'capacity');

        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Assign student to '.$row->name .'('.$row->id.')', 'url' => route('assign.student',$id)];
        $this->data['id'] = $id;
        return view('school.bus.assignlist', $this->data);

    }

    public function assignSave(Request $request)
    {
        $validated = $request->validate([
            'bus' => 'required|exists:buses,id',
            // 'class' => 'required',
            'students' => 'required|array|min:1',
            'students.*' => 'exists:students,id',
        ]);

        try {
            $db = $this->BusRepository->assign($request);
            if ($db) {
            return response()->json(['status' => true, 'message' => 'Bus updated successfully!', 'data' => $db]);
            } else {
                return response()->json(['status' => false, 'message' => 'Something went wrong.']);
            }
        } catch (\Exception $e) {
            // Handle any exceptions
                return response()->json(['status' => false, 'message' => 'Something went wrong.']);
            // return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function deleteAssigntStudent($id)
    {
        try {
            $db = $this->BusRepository->deleteAssignBus($id);
            if ($db) {
                return redirect()->back()->with('success', 'Bus assigned has been delete successfully!');
            } else {
                return redirect()->back()->with('error', 'Something went wrong.');
            }
        } catch (\Exception $e) {
            // Handle any exceptions
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

}
