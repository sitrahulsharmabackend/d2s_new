<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\InstallmentRequest;
use App\Repositories\Backend\{InstallmentRepository, SchoolRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;

class InstallmentController extends Controller
{
    protected $InstallmentRepository;
    protected $schoolRepository;
    public $data = [];

    public function __construct(InstallmentRepository $InstallmentRepository, SchoolRepository $schoolRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->InstallmentRepository = $InstallmentRepository;
        $this->data['title'] = 'Installment';
        $this->data['headerelements'] = [
            'css' => array(
                'css/select2.min.css',
            ),
            'js' => array(
                'js/select2.min.js','js/form-common.js','js/modal-handler.js',
            ),
        ];

        $this->data['page_setting']['name'] = 'Installment';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Master', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Installment', 'url' => route('installment.index')];

        $this->data['School'] = $this->schoolRepository->allActive();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $Installment = $this->InstallmentRepository->dataTable($request);
            return $Installment;
        }

        return view('backend.installment.index', $this->data);
    }

    // Store a newly created class
    public function store(InstallmentRequest $request)
    {
        $db = $this->InstallmentRepository->create($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Class added successfully!']);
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
        $db = $this->InstallmentRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Installment status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $data['id'] = $id;
        $data['title'] = 'Edit installment';
        $data['row'] = $this->InstallmentRepository->find($id);
        return response()->json(['status' => true, 'data' => $data]);
    }

    // Update an existing school
    public function update(InstallmentRequest $request, $id)
    {
        $db = $this->InstallmentRepository->update($id, $request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Installment updated successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->InstallmentRepository->delete($id)) {
            return response()->json(['status' => true, 'msg' => 'Installment deleted successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    // Assign a school
    public function assign(Request $request)
    {
        $db = $this->InstallmentRepository->assign($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'School assigned updated successfully!']);
        } else {
            return response()->json(['status' => true, 'msg' => 'Something went wrong!']);
        }
    }

    public function InstallmentBySchool(Request $request)
    {
        $db = $this->InstallmentRepository->classBySchool($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'data found', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }
}
