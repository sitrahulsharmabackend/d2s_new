<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\InstallmentRequest;
use App\Repositories\Backend\{InstallmentRepository,SchoolRepository};
use Illuminate\Http\Request;
use Carbon\Carbon;
class InstallmentController extends Controller
{
    protected $InstallmentRepository;
    protected $schoolRepository;
    public $data = [];

    public function __construct(InstallmentRepository $InstallmentRepository,SchoolRepository $schoolRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->InstallmentRepository = $InstallmentRepository;
        $this->data['title'] = 'Installment';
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
            $Installment = $this->InstallmentRepository->dataTable($request);
            $totalRecords = $this->InstallmentRepository->allcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $Installment->get()->map(function ($Installment) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if($Installment->status == 1)
                    {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $Installment->id,
                        'name' => $Installment->name,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$Installment->id.'" data-action="update-Installment-status"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'created_at' => Carbon::parse($Installment->created)->format('d-M-Y h:i A'),
                        'action' => '<a  href="javascript:void(0);" data-toggle="modal" data-target="#exampleModal" data-value="'.$Installment->name.'" data-url-action="'.route('installment.update',$Installment->id).'" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('installment.destroy', $Installment->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);

        }

        return view('backend.installment.index', $this->data);
    }

    // Store a newly created class
    public function store(InstallmentRequest $request)
    {
        $db = $this->InstallmentRepository->create($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'Class added successfully!']);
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
        $db = $this->InstallmentRepository->updateStatus($request);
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
        $this->data['title'] = 'Edit installment';
        $this->data['installment'] = $this->InstallmentRepository->find($id);
        return view('backend.installment.index', $this->data);
    }

    // Update an existing school
    public function update(InstallmentRequest $request, $id)
    {
        $db = $this->InstallmentRepository->update($id,$request);
        if($db)
        {
            return redirect()->route('installment.index')->with('success', 'Installment updated successfully!');
        }else{
            return redirect()->route('installment.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->InstallmentRepository->delete($id))
        {
            return redirect()->route('installment.index')->with('success', 'Installment deleted successfully!');
        }
    }

    // Assign a school
    public function assign(Request $request)
    {
        $db = $this->InstallmentRepository->assign($request);
        if($db)
        {
            return redirect()->route('installment.index')->with('success', 'School assigned updated successfully!');
        }else{
            return redirect()->route('installment.index')->with('error', 'Something went wrong!');
        }
    }

    public function InstallmentBySchool(Request $request)
    {
        $db = $this->InstallmentRepository->classBySchool($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'data found','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }


}
