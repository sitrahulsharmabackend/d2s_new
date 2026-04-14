<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\NotificationTemplatesRequest;
use App\Model\NotificationTemplate;
use App\Repositories\School\{NotificationTemplatesRepositry};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class NotificationTemplatesController extends Controller
{
    protected $NotificationTemplatesRepositry;
    public $data = [];

    public function __construct(NotificationTemplatesRepositry $NotificationTemplatesRepositry)
    {
        $this->NotificationTemplatesRepositry = $NotificationTemplatesRepositry;
        $this->data['title'] = 'Notification Templates';
        $this->data['headerelements'] = array(
            'css' => array(),
            'js' => array('js/ckeditor/ckeditor.js', 'js/ckeditor/samples/js/sample.js',
                'js/notification.js'),
        );
        $this->data['page_setting']['name'] = 'Notification Templates';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Alert Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Notification Templates', 'url' => route('notification-template.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->NotificationTemplatesRepositry->dataTable($request);
            return DataTables::of($query)
                ->addIndexColumn()  // Automatically adds DT_RowIndex
                ->addColumn('status', function ($row) {
                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('notification-template.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
                })
                ->addColumn('action', function ($row) {
                    $edit = '<button type="button" class="btn btn-info btn-sm open-modal" data-module="notification-template" data-id="' . $row->id . '">
    <i class="fas fa-edit"></i>
</button>';
                    $delete = '<form action="' . route('notification-template.destroy', $row->id) . '" method="POST" style="display:inline;">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                        </form>';
                    return $edit . ' ' . $delete;
                })
                ->rawColumns(['status', 'action'])  // Let HTML render properly
                ->make(true);
        }

        return view('school.NotificationTemplates.index', $this->data);
    }

    public function create()
    {
        return view('school.NotificationTemplates.form', $this->data);
    }

    public function store(NotificationTemplatesRequest $request)
    {
        $db = $this->NotificationTemplatesRepositry->create($request);
        return response()->json($db);
    }

    public function show(NotificationTemplate $NotificationTemplate)
    {
        return view('school.NotificationTemplates.index');
    }

    public function updateStatus(Request $request)
    {
        $db = $this->NotificationTemplatesRepositry->updateStatus($request);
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
        $this->data['title'] = 'Edit Notification Templates';
        $this->data['row'] = $this->NotificationTemplatesRepositry->find($id);
        return view('school.NotificationTemplates.form', $this->data);
    }

    // Update an existing school
    public function update(NotificationTemplatesRequest $request, $id)
    {
        $db = $this->NotificationTemplatesRepositry->update($id, $request);
        return response()->json($db);
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->NotificationTemplatesRepositry->delete($id)) {
            return redirect()->route('notice-board-template.index')->with('success', 'Template deleted successfully!');
        }
    }
}
