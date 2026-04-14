<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SessionRequest;
use App\Repositories\Backend\{SessionRepository, SchoolRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    protected $schoolRepository;
    protected $SessionRepository;
    public $data = [];

    public function __construct(SessionRepository $SessionRepository, SchoolRepository $schoolRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->SessionRepository = $SessionRepository;
        $this->data['title'] = 'Session';
        $this->data['headerelements'] = [];
        $this->data['School'] = $this->schoolRepository->allActive();
        $this->data['headerelements']['js'] = ['js/form-common.js'];
        $this->data['page_setting']['name'] = 'Session';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Master', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Session', 'url' => route('session.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->SessionRepository->dataTable($request);
        }
        return view('backend.session.index', $this->data);
    }

    // Store a newly created Session
    public function store(SessionRequest $request)
    {
        $db = $this->SessionRepository->create($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Session added successfully!']);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('session.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->SessionRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Session status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $data['id'] = $id;
        $data['title'] = 'Edit session';
        $data['row'] = $this->SessionRepository->find($id);
        return response()->json(['status' => true, 'data' => $data]);
    }

    // Update an existing school
    public function update(SessionRequest $request, $id)
    {
        $db = $this->SessionRepository->update($id, $request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Session updated successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->SessionRepository->delete($id)) {
            return response()->json(['status' => true, 'msg' => 'Session deleted successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    // Assign a school
    public function assign(Request $request, $id)
    {
        $db = $this->SessionRepository->assign($id, $request);
        if ($db) {
            return redirect()->route('session.index')->with('success', 'School assigned updated successfully!');
        } else {
            return redirect()->route('session.index')->with('error', 'Something went wrong!');
        }
    }
}
