<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\ClassRequest;
use App\Repositories\Backend\{ClassRepository,SchoolRepository};
use Illuminate\Http\Request;
use Carbon\Carbon;
class ClassController extends Controller
{
    protected $schoolRepository;
    protected $ClassRepository;
    public $data = [];

    public function __construct(ClassRepository $ClassRepository,SchoolRepository $schoolRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->ClassRepository = $ClassRepository;
        $this->data['title'] = 'Class';
        $this->data['headerelements'] = ['js' => array(
                'js/class.js',
            ),];
        $this->data['School'] = $this->schoolRepository->allActive();

    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $class = $this->ClassRepository->dataTable($request);
            $totalRecords = $this->ClassRepository->allcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $class->get()->map(function ($class) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if($class->status == 1)
                    {
                        $cls = 'success';
                        $status = 'Active';
                    }
                    $isEmpty = function ($value) {
                        return is_null($value) || trim($value) === '';
                    };

                    // Set name using the specified order, checking for null/empty/whitespace
                    $name = !$isEmpty($class->name) ? $class->name :
                            (!$isEmpty($class->ordinal_name) ? $class->ordinal_name :
                            (!$isEmpty($class->roman_name) ? $class->roman_name :
                            (!$isEmpty($class->cardinal_name) ? $class->cardinal_name : "")));

                    return [
                        'id' => $class->id,
                        'name' => $name,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$class->id.'" data-action="update-class-status"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'created_at' => Carbon::parse($class->created)->format('d-M-Y h:i A'),
                        'action' => '<a  href="javascript:void(0);" data-toggle="modal" data-target="#classModal" data-name-value="'.($class->name ?? '').'" data-ordinal_name-value="'.($class->ordinal_name ?? '').'" data-roman_name-value="'.($class->roman_name ?? '').'" data-cardinal_name-value="'.($class->cardinal_name ?? '').'" data-url-action="'.route('class.update',$class->id).'" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('class.destroy', $class->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);
        }

        return view('backend.class.index', $this->data);
    }


    public function assignIndex(Request $request)
    {
        if ($request->ajax()) {
            $class = $this->ClassRepository->assignDataTable($request);
            $totalRecords = $this->ClassRepository->assignAllcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $class->get()->map(function ($class) {
                    $isEmpty = function ($value) {
                        return is_null($value) || trim($value) === '';
                    };

                    $class_name = $class->classes;
                    // Set name using the specified order, checking for null/empty/whitespace
                    $name = !$isEmpty($class_name->name) ? $class_name->name :
                            (!$isEmpty($class_name->ordinal_name) ? $class_name->ordinal_name :
                            (!$isEmpty($class_name->roman_name) ? $class_name->roman_name :
                            (!$isEmpty($class_name->cardinal_name) ? $class_name->cardinal_name : "")));

                    return [
                        'id' => $class_name->id,
                        'name' => $name,
                        'name' => $name,
                        'name' => $name,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$student->id.'" data-action="'.route('student.status').'"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'action' => '<a href="'.route('student.edit',$student->id).'#create" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('student.destroy', $student->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);
        }

        return view('school.class.index', $this->data);
    }

    // Store a newly created class
    public function store(Request $request)
    {
        $db = $this->ClassRepository->create($request);
        return response()->json($db);
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('class.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->ClassRepository->updateStatus($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'Class status updated successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit class';
        $this->data['class'] = $this->ClassRepository->find($id);
        return view('backend.class.index', $this->data);
    }

    // Update an existing school
    public function update(Request $request, $id)
    {
        $db = $this->ClassRepository->update($id,$request);
        return response()->json($db);
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->ClassRepository->delete($id))
        {
            return redirect()->route('class.index')->with('success', 'Class deleted successfully!');
        }
    }

    // Assign a school
    public function assign(Request $request)
    {
        $db = $this->ClassRepository->assign($request);
        if($db)
        {
            return response()->json(['status'=>true,'message'=> 'Class assigned successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'message'=> 'Something went wrong.']);
        }
    }

    public function classBySchool(Request $request)
    {
        $db = $this->ClassRepository->classBySchool($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'data found','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }


}
