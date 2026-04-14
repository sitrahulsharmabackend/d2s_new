<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\FeesTypeRequest;
use App\Repositories\Backend\{FeesTypeRepository, SchoolRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;

class FeesTypeController extends Controller
{
    protected $FeesTypeRepository;
    protected $schoolRepository;
    public $data = [];

    public function __construct(FeesTypeRepository $FeesTypeRepository, SchoolRepository $schoolRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->FeesTypeRepository = $FeesTypeRepository;
        $this->data['title'] = 'Fees Type';
        $this->data['headerelements'] = [
            'css' => array(
                'css/select2.min.css',
            ),
            'js' => array(
                'js/select2.min.js','js/form-common.js','js/modal-handler.js',
            ),
        ];

        // $this->data['headerelements']['js'] = ['js/form-common.js', 'js/select2.js'];
        $this->data['page_setting']['name'] = 'Fees Type';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Master', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Fees Type', 'url' => route('feestype.index')];

        $this->data['School'] = $this->schoolRepository->allActive();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->FeesTypeRepository->dataTable($request);
        }
        return view('backend.feestype.index', $this->data);
    }

    // Store a newly created class
    public function store(FeesTypeRequest $request)
    {
        $db = $this->FeesTypeRepository->create($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Fees Type added successfully!']);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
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
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Fees Type status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $data['id'] = $id;
        $data['title'] = 'Edit Fees Type';
        $data['row'] = $this->FeesTypeRepository->find($id);
        return response()->json(['status' => true, 'data' => $data]);

    }

    // Update an existing school
    public function update(FeesTypeRequest $request, $id)
    {
        $db = $this->FeesTypeRepository->update($id, $request);
         if ($db) {
            return response()->json(['status' => true, 'msg' => 'Fees Type updated successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->FeesTypeRepository->delete($id)) {
            return response()->json(['status' => true, 'msg' => 'Fees Type deleted successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    // Assign a school
    public function assign(Request $request)
    {
        $db = $this->FeesTypeRepository->assign($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'School assigned successfully!']);

            return redirect()->route('feestype.index')->with('success', 'School assigned updated successfully!');
        }
             return response()->json(['status' => false, 'msg' => 'Something went wrong!']);

    }

    public function FeesTypeBySchool(Request $request)
    {
        $db = $this->FeesTypeRepository->classBySchool($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'data found', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }
}
