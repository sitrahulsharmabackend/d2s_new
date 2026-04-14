<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\BusRouteRequest;
use App\Repositories\School\BusRouteRepository;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\{BusRoute};
use Yajra\DataTables\DataTables;

use Illuminate\Support\Facades\Auth;

class BusRouteController extends Controller
{
    protected $BusRouteRepository;
    public $data = [];

    public function __construct(BusRouteRepository $BusRouteRepository)
    {
        $this->BusRouteRepository = $BusRouteRepository;
        $this->data['title'] = 'Bus Route';
        $this->data['headerelements'] = ['js'=>['js/bus-route.js']];
         $this->data['page_setting']['name'] = 'Bus Route';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Bus Route', 'url' => route('bus-route.index')];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->BusRouteRepository->dataTable($request);
             return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('status', function ($row) {
                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('bus-route.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
                })
            ->editColumn('class_name', function ($class) {
                return $class->class_name ?: '-';
            })
            ->addColumn('action', function ($class) {
                $editForm = '<button type="button" class="btn btn-info btn-sm open-bus-route-modal" data-id="'.$class->id .'">
    <i class="fas fa-edit"></i>
</button>';
                $deleteForm = '<form action="'.route('bus-route.destroy', $class->id).'" method="POST" style="display:inline;">'
                    .csrf_field().method_field("DELETE").'
                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                </form>';
                return $editForm . ' '. $deleteForm;
            })
            ->rawColumns(['status', 'action'])
            ->make(true);


        }
        return view('school.bus-route.index', $this->data);
    }



    public function create()
{
    return view('school.bus-route.form');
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
        return view('school.bus-route.form', $this->data);
    }

    // Update an existing school
    public function update(BusRouteRequest $request, $id)
    {
        $db = $this->BusRouteRepository->update($id,$request);
       if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'Bus route status updated successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->BusRouteRepository->delete($id))
        {
            return response()->json(['status' => true]);

            return redirect()->route('bus-route.index')->with('success', 'Bus route deleted successfully!');
        }
    }
}
