<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SubjectRequest;
use App\Repositories\Backend\{SubjectRepository, SchoolRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    protected $schoolRepository;
    protected $SubjectRepository;
    public $data = [];

    public function __construct(SubjectRepository $SubjectRepository, SchoolRepository $schoolRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->SubjectRepository = $SubjectRepository;
        $this->data['title'] = 'Subject';
        $this->data['headerelements'] = [
            'css' => array(
                'css/select2.min.css',
            ),
            'js' => array(
                'js/select2.min.js','js/form-common.js','js/modal-handler.js',
            ),
        ];
        $this->data['page_setting']['name'] = 'Subject';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Subject', 'url' => route('subject.index')];
        $this->data['School'] = $this->schoolRepository->allActive();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $subject = $this->SubjectRepository->dataTable($request);
            return $subject;
        }

        return view('backend.subject.index', $this->data);
    }

    // Store a newly created subject
    public function store(SubjectRequest $request)
    {
        $db = $this->SubjectRepository->create($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'subject added successfully!']);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('subject.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->SubjectRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Subject status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $data['id'] = $id;
        $data['title'] = 'Edit subject';
        $data['row'] = $this->SubjectRepository->find($id);
        return response()->json(['status' => true, 'data' => $data]);
    }

    // Update an existing school
    public function update(SubjectRequest $request, $id)
    {
        $db = $this->SubjectRepository->update($id, $request);
       if ($db) {
            return response()->json(['status' => true, 'msg' => 'Subject updated successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->SubjectRepository->delete($id)) {
               return response()->json(['status' => true, 'msg' => 'Subject deleted successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    // Assign a school
    public function assign(Request $request)
    {
        $db = $this->SubjectRepository->assign($request);
        return response()->json($db);
    }

    public function subjectBySchool(Request $request)
    {
        $db = $this->SubjectRepository->subjectBySchool($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'data found', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }
}
