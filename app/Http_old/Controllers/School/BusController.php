<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\BusRequest;
use App\Repositories\School\BusRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BusController extends Controller
{
    protected $BusRepository;
    public $data = [];

    public function __construct(BusRepository $BusRepository)
    {
        $this->BusRepository = $BusRepository;
        $this->data['title'] = 'Bus';
        $this->data['headerelements'] = [
            'js' => array(
                'js/bus.js',
            ),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $row = $this->BusRepository->dataTable($request);
            $totalRecords = $this->BusRepository->allcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $row->get()->map(function ($row, $i) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if ($row->status == 1) {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $i + 1,
                        'name' => $row->name,
                        'bus_number' => $row->bus_number,
                        'capacity' => $row->capacity,
                        'driver_name' => $row->driver_name,
                        'driver_contact_number' => $row->driver_contact_number,
                        'description' => $row->description,
                        'students_total' => $row->students_total,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="' . $row->id . '" data-action="' . route('bus.status') . '"><span class="badge badge-' . $cls . '">' . $status . '</span></a>',
                        'action' => '<a href="' . route('bus.edit', $row->id) . '#create" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="' . route('bus.destroy', $row->id) . '" method="POST" style="display:inline;">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);
        }
        $this->data['BusData'] = $this->BusRepository->findWhere(['school_id' => session('school_id'), 'status' => 1])->select('id', 'name', 'capacity');

        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        return view('school.bus.index', $this->data);
    }

    // Store a newly created
    public function store(BusRequest $request)
    {
        $db = $this->BusRepository->create($request);

        if ($db) {
            return redirect()->route('bus.index')->with('success', 'Bus added successfully!');
        } else {
            return redirect()->route('bus.index')->with('error', 'Something went wrong!');
        }
    }

    // // Show details of a single school
    public function show(Bus $bus)
    {
        return view('school.bus.index', compact('bus'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->BusRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Bus status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['BusData'] = $this->BusRepository->findWhere(['school_id' => session('school_id'), 'status' => 1])->select('id', 'name', 'capacity');
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit bus';
        $this->data['row'] = $this->BusRepository->find($id);
        return view('school.bus.index', $this->data);
    }

    // Update an existing school
    public function update(BusRequest $request, $id)
    {
        $db = $this->BusRepository->update($id, $request);
        if ($db) {
            return redirect()->route('bus.index')->with('success', 'Bus updated successfully!');
        } else {
            return redirect()->route('bus.index')->with('error', 'Something went wrong!');
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->BusRepository->delete($id)) {
            return redirect()->route('bus.index')->with('success', 'Bus deleted successfully!');
        }
    }

    public function assign(Request $request)
    {
        $validated = $request->validate([
            'bus' => 'required|exists:buses,id', 
            'class' => 'required', 
            'student' => 'required|array|min:1', 
            'student.*' => 'exists:students,id',  
        ]);

        try {
            $db = $this->BusRepository->assign($request);
            if ($db) {
                return redirect()->back()->with('success', 'Bus assigned successfully!');
            } else {
                return redirect()->back()->with('error', 'Something went wrong while assigning the bus.');
            }
        } catch (\Exception $e) {
            // Handle any exceptions
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    public function classByStudent(Request $request)
    {
        $db = $this->BusRepository->getClassByStudent($request);
        return response()->json($db);
    }
}
