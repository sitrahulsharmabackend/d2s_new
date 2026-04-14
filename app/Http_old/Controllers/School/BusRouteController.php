<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\BusRouteRequest;
use App\Repositories\School\BusRouteRepository;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\{BusRoute};

use Illuminate\Support\Facades\Auth;

class BusRouteController extends Controller
{
    protected $BusRouteRepository;
    public $data = [];

    public function __construct(BusRouteRepository $BusRouteRepository)
    {
        $this->BusRouteRepository = $BusRouteRepository;
        $this->data['title'] = 'Bus Route';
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
            $row = $this->BusRouteRepository->dataTable($request);
            $totalRecords = $this->BusRouteRepository->allcount();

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
                        'routename' => $row->routename,
                        'routedetail' => $row->routedetail,
                        'routefare' => $row->routefare,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$row->id.'" data-action="'.route('bus-route.status').'"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'created_at' => Carbon::parse($row->created_at)->format('d-M-Y h:i A'),
                        'action' => '<a href="'.route('bus-route.edit',$row->id).'#create" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('bus-route.destroy', $row->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);

        }
        return view('school.bus-route.index', $this->data);
    }

    // Store a newly created
    public function store(BusRouteRequest $request)
    {
        $db = $this->BusRouteRepository->create($request);
        return response()->json($db);
    }

    // // Show details of a single school
    public function show(BusRoute $row)
    {
        return view('school.bus-route.index', compact('row'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->BusRouteRepository->updateStatus($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'Bus route status updated successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit bus route';
        $this->data['row'] = $this->BusRouteRepository->find($id);
        return view('school.bus-route.index', $this->data);
    }

    // Update an existing school
    public function update(BusRouteRequest $request, $id)
    {
        $db = $this->BusRouteRepository->update($id,$request);
        if($db)
        {
            return redirect()->route('bus-route.index')->with('success', 'Bus route updated successfully!');
        }else{
            return redirect()->route('bus-route.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->BusRouteRepository->delete($id))
        {
            return redirect()->route('bus-route.index')->with('success', 'Bus route deleted successfully!');
        }
    }
}
