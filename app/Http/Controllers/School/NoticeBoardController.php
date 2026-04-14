<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\NoticeBoardRequest;
use App\Model\School\NoticeBoard;
use App\Repositories\Backend\{ClassRepository};
use App\Repositories\School\{TeacherRepository, NoticeBoardRepository, StudentRepository, NoticeBoardTemplatesRepositry, BusRouteRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class NoticeBoardController extends Controller
{
    protected $ClassRepository;
    protected $TeacherRepository;
    protected $NoticeBoardRepository;
    protected $StudentRepository;
    protected $NoticeBoardTemplatesRepositry;
    protected $BusRouteRepository;
    public $data = [];

    public function __construct(
        TeacherRepository $TeacherRepository, 
        ClassRepository $ClassRepository, 
        NoticeBoardRepository $NoticeBoardRepository, 
        StudentRepository $StudentRepository, 
        NoticeBoardTemplatesRepositry $NoticeBoardTemplatesRepositry,
        BusRouteRepository $BusRouteRepository
    )
    {
        $this->NoticeBoardTemplatesRepositry = $NoticeBoardTemplatesRepositry;
        $this->ClassRepository = $ClassRepository;
        $this->TeacherRepository = $TeacherRepository;
        $this->StudentRepository = $StudentRepository;
        $this->BusRouteRepository = $BusRouteRepository;
        $this->NoticeBoardRepository = $NoticeBoardRepository;
        $this->data['title'] = 'Notice Board';
        $this->data['headerelements'] = array(
            'css' => array(
                'vendor/dropify/css/dropify.min.css', 'css/select2.min.css'
            ),
            'js' => array('js/select2.min.js',
                'vendor/dropify/js/dropify.min.js', 'js/ckeditor/ckeditor.js', 'js/ckeditor/samples/js/sample.js',
                'js/notice-board.js'),
        );
        $this->data['page_setting']['name'] = 'Notice Board';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Alert Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Notice Board', 'url' => route('notice-boards.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->NoticeBoardRepository->dataTable($request);

            return DataTables::of($query)
                ->addIndexColumn() 
                ->addColumn('send_to', function ($row) {
                    if (!$row->send_to) return 'ALL';

                    $ids = explode(',', $row->send_to);

                    $users = [];

                    if ($row->type == 'TEACHER') {
                        $users = \App\Models\Teacher::whereIn('id', $ids)->where('school_id', getSchoolId())
                            ->get(['id', 'first_name as name']);
                    } elseif ($row->type == 'SCHOOL') {
                        return 'ALL';
                    } elseif ($row->type == 'STUDENT') {
                        
                        $student_type = collect(config('master.student_type'))->firstWhere('id', $row->student_type)['name'];
                        
                        if(strtolower($student_type) == 'class')
                        {
                           $class =  \App\Models\ClassAssignSchool::with('classes')->where('school_id', getSchoolId())->whereIn('class_id',$ids)->get();
                           $users = $class->map(function ($item) {
                                return [
                                    'name' => $item->classes->name ?? ''
                                ];
                            })->toArray();
                        } 
                        else if(strtolower($student_type) == 'hostler students')
                        {
                           $users =  \App\Models\Hostel::where('school_id', getSchoolId())->whereIn('id',$ids)->get(['name']);
                        } 
                        else if(strtolower($student_type) == 'viecle students')
                        {
                           $users =  \App\Models\Bus::where('school_id', getSchoolId())->whereIn('id',$ids)->get(['name']);
                        
                        
                        } else {

                            $users = \App\Models\Student::whereIn('id', $ids)->where('school_id', getSchoolId())->get(['id', 'name']);
                        }
                    }

                    // avatar HTML
                    $html = '<div class="avatar-group">';

                    $limit = 3;
                    $count = 0;

                    foreach ($users as $user) {

                        if ($count < $limit) {

                            $name = $user['name'];
                            $img = 'https://ui-avatars.com/api/?name=' . urlencode($name);

                            $html .= '
                                <img src="'.$img.'" 
                                     title="'.$name.'" 
                                     class="avatar-sm">
                            ';
                        }

                        $count++;
                    }

                    //extra count
                    if ($count > $limit) {
                        $extra = $count - $limit;
                        $html .= '<span class="avatar-more">+'.$extra.'</span>';
                    }

                    $html .= '</div>';

                    return $html;
                })
                ->addColumn('send_via', function ($row) {
                    
                    return $row->send_via ?? 'ALL';
                })
                ->editColumn('student_type', function ($row) {
                    return collect(config('master.student_type'))->firstWhere('id', $row->student_type)['name'] ?? ($row->type == 'SCHOOL' ? 'ALL' : '');
                })
                ->editColumn('message', function ($row) {

                    $fullText = $row->message ?? '';

                    $shortText = \Illuminate\Support\Str::limit($fullText, 30, '...');

                    return '<span title="'.e($fullText).'">'.$shortText.'</span>';
                })
                ->addColumn('status', function ($row) {
                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('notice-boards.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
                })
                ->addColumn('action', function ($row) {
                    $edit = '';

                    if ($row->schedule_type == 'LATER' && !empty($row->schedule_at) && Carbon::parse($row->schedule_at)->greaterThan(today())) {
                        $edit = '<button type="button" class="btn btn-info btn-sm open-modal" data-module="notice-boards" data-id="' . $row->id . '">
    <i class="fas fa-edit"></i>
</button>';
                    }

                    $delete = '<form action="' . route('notice-boards.destroy', $row->id) . '" method="POST" style="display:inline;">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                        </form>';
                    return $edit . ' ' . $delete;
                })
                ->rawColumns(['status', 'action','send_to','message'])  // Let HTML render properly
                ->make(true);
        }
        $this->list();
        return view('school.noticeBoard.index', $this->data);
    }

    private function list()
    {
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['teachers_data'] = $this->TeacherRepository->allActive();
        $this->data['student_data'] = $this->StudentRepository->allActiveStudent();
        $this->data['bus_route'] = $this->BusRouteRepository->allActive();
        $this->data['template_data'] = $this->NoticeBoardTemplatesRepositry->findWhere(['status' => 1, 'school_id' => session('school_id')]);
    }

    public function create()
    {
        $this->list();
        return view('school.noticeBoard.form', $this->data);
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

        $this->data['row'] = $Records;
        // if ($Records && $Records->schedule_type != 'LATER' || Carbon::parse($Records->schedule_at)->lessThan(today())) {
        //     return redirect()->route('notice-boards.index')->with('error', 'You cant edit this notice board!');
        // }
        $this->list();
        return view('school.noticeBoard.form', $this->data);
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
