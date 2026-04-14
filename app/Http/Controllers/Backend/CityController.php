<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\CityRequest;
use App\Repositories\Backend\{CityRepository, StateRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;

class CityController extends Controller
{
    protected $CityRepository;
    protected $StateRepository;
    public $data = [];

    public function __construct(CityRepository $CityRepository, StateRepository $StateRepository)
    {
        $this->CityRepository = $CityRepository;
        $this->StateRepository = $StateRepository;
        $this->data['title'] = 'City';
        $this->data['headerelements'] = [];
        $this->data['headerelements']['js'] = ['js/city.js'];
        $this->data['State'] = $this->StateRepository->all();
        $this->data['page_setting']['name'] = 'City';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Master', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'City', 'url' => route('city.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->CityRepository->dataTable($request);
        }

        return view('backend.city.index', $this->data);
    }

    // Store a newly created city
    public function store(CityRequest $request)
    {
        $db = $this->CityRepository->create($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'City added successfully!']);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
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
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'City status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $data['id'] = $id;
        $data['title'] = 'Edit city';
        $data['city'] = $this->CityRepository->find($id);
        return response()->json(['status' => true, 'data' => $data]);
    }

    // Update an existing school
    public function update(CityRequest $request, $id)
    {
        $db = $this->CityRepository->update($id, $request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'City updated successfully!']);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->CityRepository->delete($id)) {
            return response()->json(['status' => true, 'msg' => 'City deleted successfully!']);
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
            $data = $this->CityRepository->findState($state_id);
        } else {
            $status = false;
            $data = '';
        }

        return response()->json(['status' => $status, 'msg' => 'no city found.', 'data' => $data]);
    }
}
