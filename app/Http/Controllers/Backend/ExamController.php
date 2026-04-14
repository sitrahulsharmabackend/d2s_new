<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\ExamRequest;
use App\Repositories\Backend\{ExamRepository, SchoolRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    protected $ExamRepository;
    protected $schoolRepository;
    public $data = [];

    public function __construct(ExamRepository $ExamRepository, SchoolRepository $schoolRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->ExamRepository = $ExamRepository;
        $this->data['title'] = 'Exam';
        $this->data['headerelements'] = [
            'css' => array(
                'css/select2.min.css',
            ),
            'js' => array(
                'js/select2.min.js','js/form-common.js','js/modal-handler.js',
            ),
        ];

        $this->data['page_setting']['name'] = 'Exam';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Exam', 'url' => route('exam.index')];

        $this->data['School'] = $this->schoolRepository->allActive();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->ExamRepository->dataTable($request);
        }
        return view('backend.exam.index', $this->data);
    }

    // Store a newly created class
    public function store(ExamRequest $request)
    {
        $db = $this->ExamRepository->create($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Exam added successfully!']);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('backend.exam.index', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->ExamRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Exam status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $data['id'] = $id;
        $data['title'] = 'Edit Exam';
        $data['row'] = $this->ExamRepository->find($id);
        return response()->json(['status' => true, 'data' => $data]);

    }

    // Update an existing school
    public function update(ExamRequest $request, $id)
    {
        $db = $this->ExamRepository->update($id, $request);
         if ($db) {
            return response()->json(['status' => true, 'msg' => 'Exam updated successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->ExamRepository->delete($id)) {
            return response()->json(['status' => true, 'msg' => 'Exam deleted successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    // Assign a school
    public function assign(Request $request)
    {
        $db = $this->ExamRepository->assign($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'School assigned successfully!']);

            return redirect()->route('exam.index')->with('success', 'School assigned updated successfully!');
        }
             return response()->json(['status' => false, 'msg' => 'Something went wrong!']);

    }

    public function FeesTypeBySchool(Request $request)
    {
        $db = $this->ExamRepository->classBySchool($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'data found', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }
}
