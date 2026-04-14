<?php

namespace App\Http\Controllers\School;

use App\Enums\RecipientType;
use App\Enums\SendMode;
use App\Enums\SendTiming;
use App\Enums\SendVia;
use App\Http\Controllers\Controller;
use App\Http\Requests\School\CreateNotificationRequest;
use App\Repositories\School\BusRepository;
use App\Repositories\School\HostelRepository;
use App\Repositories\School\NotificationTemplatesRepositry;
use App\Repositories\School\StudentRepository;
use App\Repositories\School\TeacherRepository;
use App\Repositories\School\NotificationRepository;
use App\Services\Notification\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class NotificationController extends Controller
{
    public $data = [];
    private $hostelRepo;
    private $NotificationRepository;
    private $busRepo;
    private $teacherRepo;
    private $StudentRepository;
    private $NotificationTemplatesRepositry;

    public function __construct(BusRepository $busRepo, HostelRepository $hostelRepo, TeacherRepository $teacherRepo, StudentRepository $StudentRepository, NotificationTemplatesRepositry $NotificationTemplatesRepositry,NotificationRepository $NotificationRepository)
    {
        $this->hostelRepo = $hostelRepo;
        $this->busRepo = $busRepo;
        $this->teacherRepo = $teacherRepo;
        $this->NotificationRepository = $NotificationRepository;
        $this->StudentRepository = $StudentRepository;
        $this->NotificationTemplatesRepositry = $NotificationTemplatesRepositry;
        $this->data['title'] = 'Notification';
        $this->data['headerelements'] = array(
            'css' => array('css/select2.min.css'),
            'js' => array('js/select2.min.js',
                'js/notification.js'),
        );
        $this->data['page_setting']['name'] = 'Notification';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Alert Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Notification', 'url' => route('notice-board-template.index')];
    }

    public function index()
    {
        if (request()->ajax()) {
            $query = $this->NotificationRepository->dataTable(request());
            return DataTables::of($query)
                ->addIndexColumn()  // Automatically adds DT_RowIndex
                ->addColumn('status', function ($row) {
                    return '';
                })
                ->addColumn('action', function ($row) {
                    return '';
                })
                ->rawColumns(['status', 'action'])  // Let HTML render properly
                ->make(true);
        }
        return view('school.notification.index', $this->data);
    }

    public function create()
    {
        $this->data['recipient_type'] = RecipientType::list();
        $this->data['mode'] = SendMode::list();
        $this->data['timing'] = SendTiming::list();
        $this->data['send_via'] = SendVia::list();

        $this->data['teacher_list'] = $this->teacherRepo->allStaff();
        $this->data['templates_list'] = $this->NotificationTemplatesRepositry->allActive();
        $assign_class = getSchoolByClassSection(session('school_id'));
        $this->data['class_List'] = collect($assign_class)->unique('class_id')->values();

        $this->data['hostel_list'] = $this->hostelRepo->allActive();
        $this->data['bus_list'] = $this->busRepo->allActive();
        return view('school.notification.form', $this->data);
    }

    public function store(
        CreateNotificationRequest $request,
        NotificationService $service
    ) {
        $notification = $service->send(array_merge(
            $request->validated(),
            [
                'school_id' => session('school_id'),
                'session_id' => session('session_id'),
            ]
        ));

        return response()->json([
            'status' => true,
            'message' => 'Notification queued successfully',
            'data' => $notification
        ]);
    }

    public function filters()
    {
        $class_id = request('id');
        $type = request('type');
        $data = [];
        if ($type == 'STUDENT') {
            $data = $this->StudentRepository->getStudentQuery('', '', ['student_envelopes.class_id' => $class_id])->get();
        }
        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }
}
