<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\FeesTypeRequest;
use App\Repositories\Backend\{FeesTypeRepository,SchoolRepository};
use Illuminate\Http\Request;
use Carbon\Carbon;
class FeesTypeController extends Controller
{
    protected $FeesTypeRepository;
    protected $schoolRepository;
    public $data = [];

    public function __construct(FeesTypeRepository $FeesTypeRepository,SchoolRepository $schoolRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->FeesTypeRepository = $FeesTypeRepository;
        $this->data['title'] = 'Fees Type';
        $this->data['headerelements'] = ['js' => array(
                'js/select2.js',
            ),];

        $this->data['School'] = $this->schoolRepository->allActive();

    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $FeesType = $this->FeesTypeRepository->dataTable($request);
            $totalRecords = $this->FeesTypeRepository->allcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $FeesType->get()->map(function ($FeesType) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if($FeesType->status == 1)
                    {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $FeesType->id,
                        'name' => $FeesType->name,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$FeesType->id.'" data-action="update-FeesType-status"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'created_at' => Carbon::parse($FeesType->created)->format('d-M-Y h:i A'),
                        'action' => '<a  href="javascript:void(0);" data-toggle="modal" data-target="#exampleModal" data-value="'.$FeesType->name.'" data-url-action="'.route('feestype.update',$FeesType->id).'" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('feestype.destroy', $FeesType->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);

        }

        return view('backend.feestype.index', $this->data);
    }

    // Store a newly created class
    public function store(FeesTypeRequest $request)
    {
        $db = $this->FeesTypeRepository->create($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'Fees Type added successfully!']);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);

        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('class.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->FeesTypeRepository->updateStatus($request);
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
        $this->data['title'] = 'Edit Fees Type';
        $this->data['installment'] = $this->FeesTypeRepository->find($id);
        return view('backend.feestype.index', $this->data);
    }

    // Update an existing school
    public function update(FeesTypeRequest $request, $id)
    {
        $db = $this->FeesTypeRepository->update($id,$request);
        if($db)
        {
            return redirect()->route('feestype.index')->with('success', 'Fees Type updated successfully!');
        }else{
            return redirect()->route('feestype.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->FeesTypeRepository->delete($id))
        {
            return redirect()->route('feestype.index')->with('success', 'Fees type deleted successfully!');
        }
    }

    // Assign a school
    public function assign(Request $request)
    {
        $db = $this->FeesTypeRepository->assign($request);
        if($db)
        {
            return redirect()->route('feestype.index')->with('success', 'School assigned updated successfully!');
        }else{
            return redirect()->route('feestype.index')->with('error', 'Something went wrong!');
        }
    }

    public function FeesTypeBySchool(Request $request)
    {
        $db = $this->FeesTypeRepository->classBySchool($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'data found','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }


}
