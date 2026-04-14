<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StateRequest;
use App\Repositories\Backend\{StateRepository};
use Illuminate\Http\Request;
use Carbon\Carbon;
class StateController extends Controller
{
    protected $schoolRepository;
    protected $StateRepository;
    public $data = [];

    public function __construct(StateRepository $StateRepository)
    {
        $this->StateRepository = $StateRepository;
        $this->data['title'] = 'State';
        $this->data['headerelements'] = [];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $state = $this->StateRepository->dataTable($request);
            $totalRecords = $this->StateRepository->allcount();
            $index = $request->start +1;
            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,         
                'recordsFiltered' => $totalRecords,      
                'data' => $state->get()->map(function ($state) use(&$index) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if($state->status == 1)
                    {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $index++,
                        'name' => $state->name,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$state->id.'" data-action="update-state-status"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'created' =>$state->created ? Carbon::parse($state->created)->format('d-M-Y h:i A') :'',
                        'action' => '<a href="'.route('state.edit',$state->id).'#create" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('state.destroy', $state->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),               
            ]);

        }

        return view('backend.state.index', $this->data);
    }

    // Store a newly created state
    public function store(StateRequest $request)
    {
        $db = $this->StateRepository->create($request);
        if($db)
        {
            return redirect()->route('state.index')->with('success', 'State added successfully!');
        }else{
            return redirect()->route('state.index')->with('error', 'Something went wrong!');
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('state.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->StateRepository->updateStatus($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'State status updated successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit State';
        $this->data['state'] = $this->StateRepository->find($id);
        return view('backend.state.index', $this->data);
    }

    // Update an existing school
    public function update(StateRequest $request, $id)
    {
        $db = $this->StateRepository->update($id,$request);
        if($db)
        {
            return redirect()->route('state.index')->with('success', 'State updated successfully!');
        }else{
            return redirect()->route('state.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->StateRepository->delete($id))
        {
            return redirect()->route('state.index')->with('success', 'State deleted successfully!');
        }
    }

    /**
     * specified resource from storage.
     */
    public function getcity(Request $request)
    {
        $state_id = $request->state_id;
        if($state_id)
        {
            $status = true;
            $data = $this->StateRepository->find($state_id);
        }else{

            $status = false;
            $data = '';
        }

        return response()->json(['status'=>$status,'msg'=>'no city']);
    }

}
