<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\HostelRequest;
use App\Repositories\School\HostelRepository;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\{Hostel};

use Illuminate\Support\Facades\Auth;

class HostelController extends Controller
{
    protected $HostelRepository;
    public $data = [];

    public function __construct(HostelRepository $HostelRepository)
    {
        $this->HostelRepository = $HostelRepository;
        $this->data['title'] = 'Hostel';
        $this->data['headerelements'] = ['js' => array(
            'js/bus-route.js',
        )];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $row = $this->HostelRepository->dataTable($request);
            $totalRecords = $this->HostelRepository->allcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $row->get()->map(function ($row,$i) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if($row->status == 1)
                    {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $i+1,
                        'name' => $row->name,
                        'hostel_no' => $row->hostel_no,
                        'warden_name' => $row->warden_name,
                        'students_total' => $row->students_total,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$row->id.'" data-action="'.route('hostel.status').'"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        // 'created_at' => Carbon::parse($row->created_at)->format('d-M-Y h:i A'),
                        'action' => '<a href="'.route('hostel.edit',$row->id).'#create" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('hostel.destroy', $row->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);

        }
        return view('school.hostel.index', $this->data);
    }

    // Store a newly created
    public function store(HostelRequest $request)
    {
        $db = $this->HostelRepository->create($request);
        return response()->json($db);
    }

    // // Show details of a single school
    public function show(Hostel $row)
    {
        return view('school.hostel.index', compact('row'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->HostelRepository->updateStatus($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'Hostel status updated successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit Hostel';
        $this->data['row'] = $this->HostelRepository->find($id);
        return view('school.hostel.index', $this->data);
    }

    // Update an existing school
    public function update(HostelRequest $request, $id)
    {
        $db = $this->HostelRepository->update($id,$request);
        if($db)
        {
            return redirect()->route('hostel.index')->with('success', 'Hostel updated successfully!');
        }else{
            return redirect()->route('hostel.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->HostelRepository->delete($id))
        {
            return redirect()->route('hostel.index')->with('success', 'Hostel deleted successfully!');
        }
    }
}
