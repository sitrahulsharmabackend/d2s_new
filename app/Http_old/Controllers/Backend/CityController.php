<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\CityRequest;
use App\Repositories\Backend\{CityRepository,StateRepository};
use Illuminate\Http\Request;
use Carbon\Carbon;

class CityController extends Controller
{
    protected $CityRepository;
    protected $StateRepository;
    public $data = [];

    public function __construct(CityRepository $CityRepository,StateRepository $StateRepository)
    {
        $this->CityRepository = $CityRepository;
        $this->StateRepository = $StateRepository;
        $this->data['title'] = 'City';
        $this->data['headerelements'] = [];
        $this->data['State'] = $this->StateRepository->all();
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $city = $this->CityRepository->dataTable($request);
            $totalRecords = $this->CityRepository->allcount();
            $index = request('start');
            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,         
                'recordsFiltered' => $totalRecords,      
                'data' => $city->get()->map(function ($city) use(&$index) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if($city->status == 1)
                    {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $index++,
                        'name' => $city->name,
                        'state_name' => $city->state ? $city->state->name : '',
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$city->id.'" data-action="update-city-status"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'created_at' => Carbon::parse($city->created)->format('d-M-Y h:i A'),
                        'action' => '<a href="'.route('city.edit',$city->id).'#create" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('city.destroy', $city->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),               
            ]);

        }

        return view('backend.city.index', $this->data);
    }

    // Store a newly created city
    public function store(CityRequest $request)
    {
        $db = $this->CityRepository->create($request);
        if($db)
        {
            return redirect()->route('city.index')->with('success', 'City added successfully!');
        }else{
            return redirect()->route('city.index')->with('error', 'Something went wrong!');
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('city.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->CityRepository->updateStatus($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'City status updated successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit city';
        $this->data['city'] = $this->CityRepository->find($id);
        // print_r($this->data['city']);die;
        return view('backend.city.index', $this->data);
    }

    // Update an existing school
    public function update(CityRequest $request, $id)
    {
        $db = $this->CityRepository->update($id,$request);
        if($db)
        {
            return redirect()->route('city.index')->with('success', 'City updated successfully!');
        }else{
            return redirect()->route('city.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->CityRepository->delete($id))
        {
            return redirect()->route('city.index')->with('success', 'City deleted successfully!');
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
            $data = $this->CityRepository->findState($state_id);
        }else{

            $status = false;
            $data = '';
        }

        return response()->json(['status'=>$status,'msg'=>'no city found.','data'=>$data]);
    }
}
