<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\HostelRequest;
use App\Models\{Hostel};
use App\Repositories\School\HostelRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class HostelController extends Controller
{
    protected $HostelRepository;
    public $data = [];

    public function __construct(HostelRepository $HostelRepository)
    {
        $this->HostelRepository = $HostelRepository;
        $this->data['title'] = 'Hostel';
        $this->data['headerelements'] = ['js' => ['js/hostel.js']];
         $this->data['page_setting']['name'] = 'Hostel';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Hostel', 'url' => route('hostel.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->HostelRepository->dataTable($request);
            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('status', function ($class) {
                    $cls = $class->status == 1 ? 'success' : 'danger';
                    $status = $class->status == 1 ? 'Active' : 'Inactive';
                    return '<a href="javascript:void(0);" id="status-update" data-id="' . $class->id . '" data-action="' . route('hostel.status') . '"><span class="badge badge-' . $cls . '">' . $status . '</span></a>';
                })
                ->editColumn('class_name', function ($class) {
                    return $class->class_name ?: '-';
                })
                ->addColumn('action', function ($class) {
                     $editForm = '<button type="button" class="btn btn-info btn-sm open-hostel-modal" data-id="'.$class->id .'">
    <i class="fas fa-edit"></i>
</button>';
                    $deleteForm = '<form action="' . route('hostel.destroy', $class->id) . '" method="POST" style="display:inline;">'
                        . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                </form>';
                    return $editForm . ' '.$deleteForm;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('school.hostel.index', $this->data);
    }

    public function create()
    {
        return view('school.hostel.form');
    }

    // Store a newly created
    public function store(HostelRequest $request)
    {
        $db = $this->HostelRepository->create($request);
        return response()->json($db);
    }

    // // Show details of a single school
    public function show(Hostel $row)
    {
        return view('school.hostel.index', compact('row'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->HostelRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Hostel status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit Hostel';
        $this->data['row'] = $this->HostelRepository->find($id);
        return view('school.hostel.form', $this->data);
    }

    // Update an existing school
    public function update(HostelRequest $request, $id)
    {
        $db = $this->HostelRepository->update($id, $request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Hostel updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->HostelRepository->delete($id)) {
            return redirect()->route('hostel.index')->with('success', 'Hostel deleted successfully!');
        }
    }
}
