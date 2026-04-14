<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\NoticeBoardTemplatesRequest;
use App\Model\NoticeBoardTemplate;
use App\Repositories\School\{NoticeBoardTemplatesRepositry};
use Carbon\Carbon;
use Illuminate\Http\Request;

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
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $state = $this->NoticeBoardTemplatesRepositry->dataTable($request);
            $totalRecords = $this->NoticeBoardTemplatesRepositry->allcount();
            $index = $request->start +1;

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $state->get()->map(function ($row) use (&$index) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if ($row->status == 1) {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $index++,
                        'message' => $row->name,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="' . $row->id . '" data-action="update-notice-board-template-status"><span class="badge badge-' . $cls . '">' . $status . '</span></a>',
                        'created_at' => Carbon::parse($row->created)->format('d-M-Y h:i A'),
                        'action' => '<a href="' . route('notice-board-template.edit', $row->id) . '#create" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="' . route('notice-board-template.destroy', $row->id) . '" method="POST" style="display:inline;">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);
        }

        return view('school.noticeBoardTemplates.index', $this->data);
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
        return response()->json($db);
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit Notice Board Templates';
        $this->data['row'] = $this->NoticeBoardTemplatesRepositry->find($id);
        return view('school.noticeBoardTemplates.index', $this->data);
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
            return redirect()->route('state.index')->with('success', 'State deleted successfully!');
        }
    }
}
