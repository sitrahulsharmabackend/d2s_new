<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Repositories\School\{SectionRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;


class SectionController extends Controller
{
    protected $SectionRepository;
    public $data = [];

    public function __construct(SectionRepository $SectionRepository)
    {
        $this->SectionRepository = $SectionRepository;
        $this->data['title'] = 'Section';
        $this->data['headerelements'] = [];
        $this->data['headerelements']['js'] = ['js/table.js'];
         $this->data['page_setting']['name'] = 'Section';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Section', 'url' => route('school.section.index')];

    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->SectionRepository->assignDataTable($request);

            return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('status', function ($class) {
                $cls = $class->status == 1 ? 'success' : 'danger';
                $status = $class->status == 1 ? 'Active' : 'Inactive';
                if($class->total > 0){
                    return '<span class="badge badge-'.$cls.'">'.$status.'</span>';
                }
                return '<a href="javascript:void(0);" id="status-update" data-id="'.$class->id.'" data-action="'.route('school.section.status').'"><span class="badge badge-'.$cls.'">'.$status.'</span></a>';
            })
            ->editColumn('class_name', function ($class) {
                return $class->class_name ?: '-';
            })
            ->addColumn('action', function ($class) {
                $deleteForm = '<form action="'.route('school.section.destroy', $class->id).'" method="POST" style="display:inline;">'
                    .csrf_field().method_field("DELETE").'
                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                </form>';
                return $deleteForm;
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
        }

        return view('school.section.index', $this->data);
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->SectionRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'section status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->SectionRepository->delete($id)) {
            return redirect()->route('school.section.index')->with('success', 'Section deleted successfully!');
        }
    }
}
