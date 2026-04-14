<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\NoticeBoardRequest;
use App\Model\School\NoticeBoard;
use App\Repositories\Backend\{ClassRepository};
use App\Repositories\School\{TeacherRepository, NoticeBoardRepository, StudentRepository,NoticeBoardTemplatesRepositry};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoticeBoardController extends Controller
{
    protected $ClassRepository;
    protected $TeacherRepository;
    protected $NoticeBoardRepository;
    protected $StudentRepository;
    protected $NoticeBoardTemplatesRepositry;
    public $data = [];

    public function __construct(TeacherRepository $TeacherRepository, ClassRepository $ClassRepository, NoticeBoardRepository $NoticeBoardRepository, StudentRepository $StudentRepository,NoticeBoardTemplatesRepositry $NoticeBoardTemplatesRepositry)
    {
        $this->NoticeBoardTemplatesRepositry = $NoticeBoardTemplatesRepositry;
        $this->ClassRepository = $ClassRepository;
        $this->TeacherRepository = $TeacherRepository;
        $this->StudentRepository = $StudentRepository;
        $this->NoticeBoardRepository = $NoticeBoardRepository;
        $this->data['title'] = 'Notice Board';
        $this->data['headerelements'] = array(
            'css' => array(
                'vendor/dropify/css/dropify.min.css',
            ),
            'js' => array(
                'vendor/dropify/js/dropify.min.js', 'js/ckeditor/ckeditor.js', 'js/ckeditor/samples/js/sample.js',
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
            $Records = $this->NoticeBoardRepository->dataTable($request);
            $totalRecords = $this->NoticeBoardRepository->allcount();
                        $index = $request->start +1;

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $Records->get()->map(function ($Records) use(&$index) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if ($Records->status == 1) {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    $action_edit = '';
                    if ($Records->schedule_type == 'LATER' && !empty($Records->schedule_at) && Carbon::parse($Records->schedule_at)->greaterThan(today())) {
                        $action_edit = '<a href="' . route('notice-boards.edit', $Records->id) . '#create" class="btn btn-default btn-circle icon">
                            <i class="fas fa-pen-nib"></i>
                        </a>';
                    }

                    return [
                        'id' => $index++,
                        'type' => $Records->type,
                        'message' => $Records->message,
                        'send_via' => $Records->send_via ?? 'ALL',
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="' . $Records->id . '" data-action="' . route('notice-boards.status') . '"><span class="badge badge-' . $cls . '">' . $status . '</span></a>',
                        'created_at' => Carbon::parse($Records->created_at)->format('d-M-Y h:i A'),
                        'action' => $action_edit . '<form action="' . route('notice-boards.destroy', $Records->id) . '" method="POST" style="display:inline;">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);
        }
        $this->list();
        return view('school.noticeBoard.index', $this->data);
    }

    private function list()
    {
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['teachers_data'] = $this->TeacherRepository->allActive();
        $this->data['student_data'] = $this->StudentRepository->allActive();
        $this->data['template_data'] = $this->NoticeBoardTemplatesRepositry->findWhere(['status'=>1,'school_id'=>session('school_id')]);
    }

    // Store a newly created
    public function store(NoticeBoardRequest $request)
    {
        $db = $this->NoticeBoardRepository->create($request);
        return response()->json($db);
    }

    public function show(NoticeBoard $NoticeBoard)
    {
        return view('school.noticeBoard.index', compact('NoticeBoard'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->NoticeBoardRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Notice Board status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit ' . $this->data['title'];
        $Records = $this->NoticeBoardRepository->find($id);

        $this->data['row'] =$Records;
        if ($Records && $Records->schedule_type != 'LATER' || Carbon::parse($Records->schedule_at)->lessThan(today())) {
            return redirect()->route('notice-boards.index')->with('error', 'You cant edit this notice board!');
        }
        $this->list();
        return view('school.noticeBoard.index', $this->data);
    }

    // Update an existing school
    public function update(NoticeBoardRequest $request, $id)
    {
        $db = $this->NoticeBoardRepository->update($id, $request);
        return response()->json($db);
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->NoticeBoardRepository->delete($id)) {
            return redirect()->route('notice-boards.index')->with('success', 'Notice Board deleted successfully!');
        }
    }

    public function filters(Request $request)
    {
        $db = $this->NoticeBoardRepository->filters($request);
        return response()->json($db);
    }
}
