<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\{SchoolRequest, SchoolPermissionRequest};
use App\Models\{School, Role};
use App\Repositories\Backend\{SchoolRepository, StateRepository};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class SchoolController extends Controller
{
    protected $schoolRepository;
    protected $StateRepository;
    public $data = [];

    public function __construct(SchoolRepository $schoolRepository, StateRepository $StateRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->StateRepository = $StateRepository;
        $this->data['headerelements'] = [
            'css' => array(
                'vendor/dropify/css/dropify.min.css',
            ),
            'js' => array(
                'js/school.js',
                'vendor/dropify/js/dropify.min.js'
            ),
        ];

        $this->data['page_setting']['name'] = 'School';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School', 'url' => route('school.index')];

        $this->data['State'] = $this->StateRepository->allActive();
        $this->data['MasterPermission'] = $this->schoolRepository->allActiveMasterPermission();
        $this->data['title'] = 'School';
    }

    // Display a list of schools
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->schoolRepository->getSchoolsForDataTable($request);
        }

        return view('backend.schools.index', $this->data);
    }

    public function create(Request $request)
    {
        return view('backend.schools.form', $this->data);
    }

    // Store a newly created school
    public function store(SchoolRequest $request)
    {
        $db = $this->schoolRepository->create($request);
        if ($db) {
            return response()->json(['status' => true, 'message' => 'School added successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'message' => 'Something went wrong.']);
        }
    }

    public function import(Request $request)
    {
        try {
            $validator = Validator::make(
                $request->all(),
                [
                    'file' => 'required',
                ],
                [
                    'file.required' => 'Please select Excel / CSV file',
                    'file.mimes' => 'Only xlsx, xls or csv files are allowed',
                ]
            );
            \Log::warning('Throught errors');
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'status_1' => false,
                    'errors' => $validator->errors()->first(),
                ], 422);
            }
            if (!$request->hasFile('file')) {
                return response()->json([
                    'status' => false,
                    'status_1' => false,
                    'message' => 'Please select Excel / CSV file',
                ], 422);
            }
            $file = $request->file('file');
            $allowedExtensions = ['xlsx', 'xls', 'csv'];
            $extension = strtolower($file->getClientOriginalExtension());
            if (!in_array($extension, $allowedExtensions)) {
                return response()->json([
                    'status' => false,
                    'status_1' => false,
                    'message' => 'Only xlsx, xls or csv files are allowed',
                ], 422);
            }

            Excel::import(
                new \App\Imports\SchoolImport,
                $request->file('file')
            );

            return response()->json([
                'status' => true,
                'message' => 'School data imported successfully'
            ]);
        } catch (\Throwable $e) {
            $errors = json_decode($e->getMessage(), true);
            return response()->json([
                'status' => false,
                'message' => 'Import failed. Fix errors and try again.',
                'error_count' => is_array($errors) ? count($errors) : 1,
                'errors' => is_array($errors) ? $errors : [$e->getMessage()]
            ], 422);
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
        $this->data['row'] = $this->data['school'];
        $this->data['role'] = Role::find(2);

        return view('backend.schools.form', $this->data);
    }

    public function permission_get($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit School';
        $this->data['school'] = $this->schoolRepository->find($id);
        $this->data['row'] = $this->data['school'];
        $this->data['role'] = Role::find(2);

        return view('backend.schools.form-permission', $this->data);
    }

    // Update an existing school
    public function update(SchoolRequest $request, $id)
    {
        $db = $this->schoolRepository->update($id, $request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'School updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->schoolRepository->delete($id)) {
            return response()->json(['status' => true, 'msg' => 'School deleted successfully!', 'data' => $id]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }
    // Delete a school
    public function delete($id)
    {
        if ($this->schoolRepository->delete($id)) {
            return response()->json(['status' => true, 'msg' => 'School deleted successfully!', 'data' => $id]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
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
            return response()->json(['status' => true, 'msg' => 'Permissions assigned to role.']);

            // return redirect()->back()->with('success', 'Permissions assigned to role.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error assigning role permissions: ' . $e->getMessage());
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);

            // return redirect()->back()->with('error', 'Failed to assign permissions: ' . $e->getMessage());
        }
    }
}
