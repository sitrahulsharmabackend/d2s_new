<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SessionRequest;
use App\Repositories\Backend\{SessionRepository,SchoolRepository};
use Illuminate\Http\Request;
use Carbon\Carbon;
class SessionController extends Controller
{
    protected $schoolRepository;
    protected $SessionRepository;
    public $data = [];

    public function __construct(SessionRepository $SessionRepository,SchoolRepository $schoolRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->SessionRepository = $SessionRepository;
        $this->data['title'] = 'Session';
        $this->data['headerelements'] = [];
        $this->data['School'] = $this->schoolRepository->allActive();

    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $session = $this->SessionRepository->dataTable($request);
            $totalRecords = $this->SessionRepository->allcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $session->get()->map(function ($session) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if($session->status == 1)
                    {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $session->id,
                        'name' => $session->name,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$session->id.'" data-action="update-session-status"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'created_at' => Carbon::parse($session->created)->format('d-M-Y h:i A'),
                        'action' => '<a href="'.route('session.edit',$session->id).'#edit" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('session.destroy', $session->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form><a href="'.route('session.edit',$session->id).'#assign" class="btn btn-info btn-circle icon">
                                            Assign to school
                                        </a>',
                    ];
                }),
            ]);

        }

        return view('backend.session.index', $this->data);
    }

    // Store a newly created Session
    public function store(SessionRequest $request)
    {
         $db = $this->SessionRepository->create($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'Session added successfully!']);

        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('session.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->SessionRepository->updateStatus($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'session status updated successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit session';
        $this->data['session'] = $this->SessionRepository->find($id);
        return view('backend.session.index', $this->data);
    }

    // Update an existing school
    public function update(SessionRequest $request, $id)
    {
        $db = $this->SessionRepository->update($id,$request);
        if($db)
        {
            return redirect()->route('session.index')->with('success', 'session updated successfully!');
        }else{
            return redirect()->route('session.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->SessionRepository->delete($id))
        {
            return redirect()->route('session.index')->with('success', 'session deleted successfully!');
        }
    }

    // Assign a school
    public function assign(Request $request, $id)
    {
        $db = $this->SessionRepository->assign($id,$request);
        if($db)
        {
            return redirect()->route('session.index')->with('success', 'School assigned updated successfully!');
        }else{
            return redirect()->route('session.index')->with('error', 'Something went wrong!');
        }
    }

}
