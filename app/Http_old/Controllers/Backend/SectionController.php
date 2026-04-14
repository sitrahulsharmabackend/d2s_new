<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SectionRequest;
use App\Repositories\Backend\{SectionRepository,SchoolRepository};
use Illuminate\Http\Request;
use Carbon\Carbon;
class SectionController extends Controller
{
    protected $schoolRepository;
    protected $SectionRepository;
    public $data = [];

    public function __construct(SectionRepository $SectionRepository,SchoolRepository $schoolRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->SectionRepository = $SectionRepository;
        $this->data['title'] = 'Section';
        $this->data['headerelements'] = ['js' => array(
                'js/section.js',
            ),];
        $this->data['School'] = $this->schoolRepository->allActive();

    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $section = $this->SectionRepository->dataTable($request);
            $totalRecords = $this->SectionRepository->allcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $section->get()->map(function ($section) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if($section->status == 1)
                    {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $section->id,
                        'name' => $section->name,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$section->id.'" data-action="update-section-status"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'created_at' => Carbon::parse($section->created)->format('d-M-Y h:i A'),
                        'action' => '<a  href="javascript:void(0);" data-toggle="modal" data-target="#exampleModal" data-value="'.$section->name.'" data-url-action="'.route('section.update',$section->id).'" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('section.destroy', $section->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);

        }

        return view('backend.section.index', $this->data);
    }

    public function assignIndex(Request $request)
    {
        if ($request->ajax()) {
            $class = $this->SectionRepository->assignDataTable($request);
            $totalRecords = $this->SectionRepository->assignAllcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $class->get()->map(function ($class,$i) {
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
                        'id' => $i + 1,
                        'class_name' => $name,
                        'name' => $class->name,
                    ];
                }),
            ]);
        }

        return view('school.section.index', $this->data);
    }

    // Store a newly created section
    public function store(SectionRequest $request)
    {
         $db = $this->SectionRepository->create($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'section added successfully!']);

        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('section.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->SectionRepository->updateStatus($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'section status updated successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit section';
        $this->data['section'] = $this->SectionRepository->find($id);
        return view('backend.section.index', $this->data);
    }

    // Update an existing school
    public function update(SectionRequest $request, $id)
    {
        $db = $this->SectionRepository->update($id,$request);
        if($db)
        {
            return redirect()->route('section.index')->with('success', 'section updated successfully!');
        }else{
            return redirect()->route('section.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->SectionRepository->delete($id))
        {
            return redirect()->route('section.index')->with('success', 'section deleted successfully!');
        }
    }

    // Assign a school
    public function assign(Request $request)
    {
        // return response()->json(['status'=>true,'message'=> 'Section Assigned successfully.','data'=>$request->all()]);
        $db = $this->SectionRepository->assign($request);

        if($db)
        {
            return response()->json(['status'=>true,'message'=> 'Section Assigned successfully.','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'message'=> 'Something went wrong.','data'=>$db]);
        }
    }

    public function sectionBySchool(Request $request)
    {
        $res =[];
        $res['Classes'] =  $this->SectionRepository->findClassBy($request->id);
        $res['ClassesData'] =  $this->SectionRepository->findSectionBy($request->id);
        return response()->json(['status'=>true,'msg'=> 'data found','data'=>$res]);

    }

    public function schoolByClass(Request $request)
    {
        $class  = [];
        if($request->id){
            $class = $this->SectionRepository->findSectionBy($request->school_id ,$request->id);
        }
        return response()->json(['status'=>'html-generate','msg'=> '','data'=>$class]);

    }

}
