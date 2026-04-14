<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\{SchoolRequest, SchoolPermissionRequest};
use App\Models\{School, Role};
use App\Repositories\Backend\{SchoolRepository, StateRepository};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SchoolController extends Controller
{
    protected $schoolRepository;
    protected $StateRepository;
    public $data = [];

    public function __construct(SchoolRepository $schoolRepository, StateRepository $StateRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->StateRepository = $StateRepository;
        $this->data['headerelements'] = array(
            'css' => array(
                'vendor/dropify/css/dropify.min.css',
            ),
            'js' => array(
                'vendor/dropify/js/dropify.min.js',
            ),
        );
        $this->data['State'] = $this->StateRepository->allActive();
        $this->data['MasterPermission'] = $this->schoolRepository->allActiveMasterPermission();
        $this->data['title'] = 'School';
    }

    // Display a list of schools
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $schools = $this->schoolRepository->getSchoolsForDataTable($request);
            $totalRecords = $this->schoolRepository->allcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $schools->get()->map(function ($school,$i) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if ($school->status == 1) {
                        $cls = 'success';
                        $status = 'Active';
                    }
// <i class="fas fa-user-lock"></i>
                    return [
                        'id' => $i+1,
                        'name' => $school->name,
                        'email' => $school->email,
                        'contact_no' => $school->contact_no,
                        'state_id' => $school->state ? $school->state->name : '',
                        'city_id' => $school->city ? $school->city->name : '',
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="' . $school->id . '" data-action="update-school-status"><span class="badge badge-' . $cls . '">' . $status . '</span></a>',
                        'created_at' => $school->created_at->format('d-M-Y h:i A'),
                        'action' => '<a href="' . route('school.edit', $school->id) . '#create" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="' . route('school.destroy', $school->id) . '" method="POST" style="display:inline;">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>
                            <a href="' . route('school.edit', $school->id) . '#permission" class="btn btn-info btn-circle icon" title="Assign Permissions">
                            <i class="fas fa-user-shield"></i>
                            </a> 
                             <a  style="" href="' . route('login.as', $school->user_id) . '" class="btn btn-primary btn-circle icon" title="Login as">
                            <i class="fas fa-sign-in-alt"></i>
                            </a> 
                            ',
                    ];
                }),
            ]);
        }

        return view('backend.schools.index', $this->data);
    }

    // Store a newly created school
    public function store(SchoolRequest $request)
    {
        $db = $this->schoolRepository->create($request);
        if ($db) {
            return redirect()->route('school.index')->with('success', 'School added successfully!');
        } else {
            return redirect()->route('school.index')->with('error', 'Something went wrong!');
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('schools.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->schoolRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'School status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit School';
        $this->data['school'] = $this->schoolRepository->find($id);
        $this->data['role'] = Role::find(2);

        return view('backend.schools.index', $this->data);
    }

    // Update an existing school
    public function update(SchoolRequest $request, $id)
    {
        $db = $this->schoolRepository->update($id, $request);
        if ($db) {
            return redirect()->route('school.index')->with('success', 'School updated successfully!');
        } else {
            return redirect()->route('school.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->schoolRepository->delete($id)) {
            return redirect()->route('school.index')->with('success', 'School deleted successfully!');
        }
    }

        // request()->merge(['role_id' => 2]);
        // Assign Permission
    // public function permission(SchoolPermissionRequest $request, $id)
    public function permission(Request $request, School $school)
{
    $validated = $request->validate([
        'role_id' => 'required|exists:roles,id',
        'permissions' => 'nullable|array',
        'permissions.*' => 'exists:permissions,id',
    ]);


    // print_r($school->id ?? 'nuill');die;

    $role = Role::findOrFail($validated['role_id']);
    $permissions = $validated['permissions'] ?? [];

    try {
        DB::beginTransaction();

        // First, remove existing permissions for this role and school
        $role->permissions()->wherePivot('user_id', $school->user_id)->detach();

        // Attach new permissions with school_id
        foreach ($permissions as $permissionId) {
            $role->permissions()->attach($permissionId, ['user_id' => $school->user_id]);
        }

        DB::commit();
        return redirect()->back()->with('success', 'Permissions assigned to role.');
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error assigning role permissions: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Failed to assign permissions: ' . $e->getMessage());
    }
}
}
