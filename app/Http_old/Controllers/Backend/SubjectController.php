<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SubjectRequest;
use App\Repositories\Backend\{SubjectRepository,SchoolRepository};
use Illuminate\Http\Request;
use Carbon\Carbon;
class SubjectController extends Controller
{
    protected $schoolRepository;
    protected $SubjectRepository;
    public $data = [];

    public function __construct(SubjectRepository $SubjectRepository,SchoolRepository $schoolRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->SubjectRepository = $SubjectRepository;
        $this->data['title'] = 'Subject';
        $this->data['headerelements'] = ['js' => array(
                'js/subject.js',
            ),];
        $this->data['School'] = $this->schoolRepository->allActive();

    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $subject = $this->SubjectRepository->dataTable($request);
            $totalRecords = $this->SubjectRepository->allcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $subject->get()->map(function ($subject) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if($subject->status == 1)
                    {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $subject->id,
                        'name' => $subject->name,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$subject->id.'" data-action="update-subject-status"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'created_at' => Carbon::parse($subject->created)->format('d-M-Y h:i A'),
                        'action' => '<a href="javascript:void(0);" data-toggle="modal" data-target="#exampleModal" data-value="'.$subject->name.'" data-url-action="'.route('subject.update',$subject->id).'" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('subject.destroy', $subject->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);

        }

        return view('backend.subject.index', $this->data);
    }

    // Store a newly created subject
    public function store(SubjectRequest $request)
    {
         $db = $this->SubjectRepository->create($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'subject added successfully!']);

        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('subject.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->SubjectRepository->updateStatus($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'subject status updated successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit subject';
        $this->data['subject'] = $this->SubjectRepository->find($id);
        // print_r($this->data['subject']);die;
        return view('backend.subject.index', $this->data);
    }

    // Update an existing school
    public function update(SubjectRequest $request, $id)
    {
        $db = $this->SubjectRepository->update($id,$request);
        if($db)
        {
            return redirect()->route('subject.index')->with('success', 'subject updated successfully!');
        }else{
            return redirect()->route('subject.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->SubjectRepository->delete($id))
        {
            return redirect()->route('subject.index')->with('success', 'subject deleted successfully!');
        }
    }

    // Assign a school
    public function assign(Request $request)
    {
        $db = $this->SubjectRepository->assign($request);
        return response()->json($db);
    }

    public function subjectBySchool(Request $request)
    {
        $db = $this->SubjectRepository->subjectBySchool($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'data found','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

}
