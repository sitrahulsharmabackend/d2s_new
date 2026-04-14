<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\NoticeBoardTemplatesRequest;
use App\Model\NoticeBoardTemplate;
use App\Repositories\School\{NoticeBoardTemplatesRepositry};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;


class NoticeBoardTemplatesController extends Controller
{
    protected $NoticeBoardTemplatesRepositry;
    public $data = [];

    public function __construct(NoticeBoardTemplatesRepositry $NoticeBoardTemplatesRepositry)
    {
        $this->NoticeBoardTemplatesRepositry = $NoticeBoardTemplatesRepositry;
        $this->data['title'] = 'Notice Board Templates';
        $this->data['headerelements'] = array(
            'css' => array(),
            'js' => array('js/ckeditor/ckeditor.js', 'js/ckeditor/samples/js/sample.js',
                'js/notice-board.js'
            ),
        );
        $this->data['page_setting']['name'] = 'Notice Board Templates';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Alert Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Notice Board Templates', 'url' => route('notice-board-template.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->NoticeBoardTemplatesRepositry->dataTable($request);
             return DataTables::of($query)
            ->addIndexColumn() // Automatically adds DT_RowIndex
            ->addColumn('status', function ($row) {
                $cls = $row->status == 1 ? 'success' : 'danger';
                $status = $row->status == 1 ? 'Active' : 'Inactive';

                return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('notice-board-template.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
            })
            ->addColumn('action', function ($row) {


                          $edit = '<button type="button" class="btn btn-info btn-sm open-modal" data-module="notice-board-template" data-id="' . $row->id . '">
    <i class="fas fa-edit"></i>
</button>';
                $delete = '<form action="' . route('notice-board-template.destroy', $row->id) . '" method="POST" style="display:inline;">
                            ' . csrf_field() . method_field("DELETE") . '
                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                        </form>';
                return $edit . ' ' . $delete;
            })
            ->rawColumns(['status', 'action']) // Let HTML render properly
            ->make(true);
        }

        return view('school.noticeBoardTemplates.index', $this->data);
    }


    public function create()
    {
        return view('school.noticeBoardTemplates.form', $this->data);
    }

    public function store(NoticeBoardTemplatesRequest $request)
    {
        $db = $this->NoticeBoardTemplatesRepositry->create($request);
        return response()->json($db);
    }

    public function show(NoticeBoardTemplate $NoticeBoardTemplate)
    {
        return view('school.noticeBoardTemplates.index');
    }

    public function updateStatus(Request $request)
    {
        $db = $this->NoticeBoardTemplatesRepositry->updateStatus($request);
         if ($db) {
            return response()->json(['status' => true, 'msg' => 'Status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit Notice Board Templates';
        $this->data['row'] = $this->NoticeBoardTemplatesRepositry->find($id);
        return view('school.noticeBoardTemplates.form', $this->data);
    }

    // Update an existing school
    public function update(NoticeBoardTemplatesRequest $request, $id)
    {
        $db = $this->NoticeBoardTemplatesRepositry->update($id, $request);
        return response()->json($db);
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->NoticeBoardTemplatesRepositry->delete($id)) {
            return redirect()->route('notice-board-template.index')->with('success', 'Template deleted successfully!');
        }
    }
}
