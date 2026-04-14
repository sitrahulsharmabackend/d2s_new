<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\PermissionRequest;
use App\Repositories\Backend\{PermissionRepository};
use Illuminate\Http\Request;
use Carbon\Carbon;
class PermissionController extends Controller
{
    protected $schoolRepository;
    protected $PermissionRepository;
    public $data = [];

    public function __construct(PermissionRepository $PermissionRepository)
    {
        $this->PermissionRepository = $PermissionRepository;
        $this->data['title'] = 'Permission';
        $this->data['headerelements'] = ['js' => array(
            'js/permission.js',
        ),];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $permission = $this->PermissionRepository->dataTable($request);
            $totalRecords = $this->PermissionRepository->allcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $permission->get()->map(function ($permission) {
                    $cls = 'danger';
                    // $status = 'Inactive';
                    // if($permission->status == 1)
                    // {
                    //     $cls = 'success';
                    //     $status = 'Active';
                    // }

                    return [
                        'id' => $permission->id,
                        'name' => $permission->name,
                        // 'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$permission->id.'" data-action="update-permission-status"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'created_at' => Carbon::parse($permission->created)->format('d-M-Y h:i A'),
                        'action' => '<a href="javascript:void(0);" data-toggle="modal" data-target="#permissionModal" data-value="'.$permission->name.'" data-url-action="'.route('permission.update',$permission->id).'" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="'.route('permission.destroy', $permission->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);

        }

        return view('backend.permission.index', $this->data);
    }

    // Store a newly created permission
    public function store(PermissionRequest $request)
    {
        $db = $this->PermissionRepository->create($request);
        if($db)
        {
            return redirect()->route('permission.index')->with('success', 'permission added successfully!');
        }else{
            return redirect()->route('permission.index')->with('error', 'Something went wrong!');
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('permission.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->PermissionRepository->updateStatus($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'permission status updated successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit Permission';
        $this->data['permission'] = $this->PermissionRepository->find($id);
        return view('backend.permission.index', $this->data);
    }

    // Update an existing school
    public function update(PermissionRequest $request, $id)
    {
        $db = $this->PermissionRepository->update($id,$request);
        if($db)
        {
            return redirect()->route('permission.index')->with('success', 'Permission updated successfully!');
        }else{
            return redirect()->route('permission.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if($this->PermissionRepository->delete($id))
        {
            return redirect()->route('permission.index')->with('success', 'Permission deleted successfully!');
        }
    }
}
