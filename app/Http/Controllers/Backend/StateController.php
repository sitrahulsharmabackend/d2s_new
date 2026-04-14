<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StateRequest;
use App\Repositories\Backend\{StateRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;

class StateController extends Controller
{
    protected $schoolRepository;
    protected $StateRepository;
    public $data = [];

    public function __construct(StateRepository $StateRepository)
    {
        $this->StateRepository = $StateRepository;
        $this->data['title'] = 'State';
        $this->data['headerelements'] = [];
        $this->data['headerelements']['js'] = ['js/form-common.js'];
        $this->data['page_setting']['name'] = 'State';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Master', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'State', 'url' => route('state.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->StateRepository->dataTable($request);
        }

        return view('backend.state.index', $this->data);
    }

    // Store a newly created state
    public function store(StateRequest $request)
    {
        $db = $this->StateRepository->create($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'State added successfully!']);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('state.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->StateRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'State status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $data['id'] = $id;
        $data['title'] = 'Edit State';
        $data['row'] = $this->StateRepository->find($id);
        return response()->json(['status' => true, 'data' => $data]);

        // return view('backend.state.index', $this->data);
    }

    // Update an existing school
    public function update(StateRequest $request, $id)
    {
        $db = $this->StateRepository->update($id, $request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'State updated successfully!']);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->StateRepository->delete($id)) {
            return response()->json(['status' => true, 'msg' => 'State deleted successfully!']);
        }
            return response()->json(['status' => false, 'msg' => 'Something went wrong!']);

    }

    /**
     * specified resource from storage.
     */
    public function getcity(Request $request)
    {
        $state_id = $request->state_id;
        if ($state_id) {
            $status = true;
            $data = $this->StateRepository->find($state_id);
        } else {
            $status = false;
            $data = '';
        }

        return response()->json(['status' => $status, 'msg' => 'no city']);
    }
}
