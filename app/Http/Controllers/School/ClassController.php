<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Repositories\School\{ClassRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ClassController extends Controller
{
    protected $ClassRepository;
    public $data = [];

    public function __construct(ClassRepository $ClassRepository)
    {
        $this->ClassRepository = $ClassRepository;
        $this->data['headerelements'] = [];
        $this->data['headerelements']['js'] = ['js/table.js'];

        $this->data['title'] = 'Class';
        $this->data['page_setting']['name'] = 'Class';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Class', 'url' => route('school.class.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->ClassRepository->assignDataTable($request);
            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('status', function ($row) {
                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';
                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('school.class.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
                })
                ->addColumn('class_name', function ($row) {
                    return $row->classes->name
                        ?? $row->classes->ordinal_name
                        ?? $row->classes->roman_name
                        ?? $row->classes->cardinal_name
                        ?? '-';
                })
                ->addColumn('action', function ($class) {
                    $deleteForm = '<form action="' . route('school.class.destroy', $class->id) . '" method="POST" style="display:inline;">'
                        . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                </form>';
                    return $deleteForm;
                })
                ->rawColumns(['status', 'class_name', 'action'])
                ->make(true);
        }

        return view('school.class.index', $this->data);
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->ClassRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Class status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->ClassRepository->delete($id)) {
            return redirect()->route('school.class.index')->with('success', 'Class deleted successfully!');
        }
    }
}
