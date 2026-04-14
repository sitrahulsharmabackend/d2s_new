<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Repositories\School\AttendanceRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class AttendanceController extends Controller
{
    protected $AttendanceRepository;
    public $data = [];

    public function __construct(AttendanceRepository $AttendanceRepository)
    {
        $this->AttendanceRepository = $AttendanceRepository;
        $this->data['title'] = 'Attendance Management';
        $this->data['title'] = 'Class';
        $this->data['headerelements'] = [
            'css' => array(
                'css/select2.min.css',
            ),
            'js' => array(
                'js/select2.min.js', 'js/attendance.js'
            ),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $this->data['Class'] = getSchoolByClassSection(session('school_id'));

        $allowed = getAllowedClasses('school', 'attendance');

        $classes = getSchoolByClassSection(session('school_id'));

        if (!$allowed['is_all'] && !empty($allowed['raw'])) {

            $classes = array_filter($classes, function ($c) use ($allowed) {
                return in_array($c['class_section_id'], $allowed['raw']);
            });
        }

        $this->data['assign_class'] = $classes;
        $this->data['page_setting']['name'] = 'Attendance';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Attandance', 'url' => route('school.attendance.index')];
        // $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        return view('school.attendance.index', $this->data);
    }

    public function report(Request $request)
    {
        $this->data['page_setting']['name'] = 'Attendance Report';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Attandance Report', 'url' => route('school.attendance.report')];

        $this->data['startYear'] = 2025;
        $this->data['currentYear'] = \Carbon\Carbon::now()->year;
        $this->data['currentMonth'] = \Carbon\Carbon::now()->month;
        $months = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ];
        $this->data['months'] = $months;

        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        return view('school.attendance.index-report', $this->data);
    }

    public function classByStudent(Request $request)
    {
        $data = array('status' => false, 'msg' => '');
        $validator = Validator::make($request->all(), [
            'class_id' => 'required',
            'date' => 'required|date|before_or_equal:today',
        ], [
            'class_id.required' => 'Class is required.',
            'date.before_or_equal' => 'Date cannot be greater than today.',
        ]);

        if ($validator->fails()) {
            $data['message'] = $validator->errors()->first();
            return response()->json($data, 200);
        }
        $db = $this->AttendanceRepository->getClassByStudent($request);
        return response()->json($db);
    }

    function store()
    {
        $db = $this->AttendanceRepository->save();
        return response()->json($db);
    }

    public function getAttendance(Request $request)
    {
        $today = \Carbon\Carbon::now();

        $month = $request->month ?? $today->month;
        $year = $request->year ?? $today->year;
        $year = $request->year ?? $today->year;
        $section_id = $request->section_id ?? 0;
        $class_id = $request->class_id ?? 0;
        $school_id = session('school_id') ?? 0;

        $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;

        // relation: attendance for given month-year
        $data = [];
        $data['attendance_month'] = $month;
        $data['attendance_year'] = $year;
        $data['class_id'] = $class_id;
        $data['section_id'] = $section_id;
        $data['school_id'] = $school_id;
        $data['session_id'] = session('session_id') ?? 0;
        $students = $this->AttendanceRepository->getStudents($data);

        // start datatable
        $datatable = datatables()
            ->of($students)
            ->addColumn('name', fn($row) => $row->name);

        $rawColumns = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $rawColumns[] = "day_$day";
            $datatable->addColumn("day_$day", function ($row) use ($day, $month, $year) {
                $date = Carbon::create($year, $month, $day);

                // Sunday / Holiday check
                if ($date->isSunday()) {
                    return '<span class="text-muted">H</span>';  // Holiday
                }

                // Attendance record
                $att = $row
                    ->attendance()
                    ->whereDate('attendance_date', $date->format('Y-m-d'))
                    ->first();
                // $att = $row->attendance->firstWhere('attendance_date', $date->format('Y-m-d'));

                if ($att) {
                    switch ($att->status) {
                        case 'Present':
                            return '<i class="fas fa-check text-success"></i>';
                        case 'Absent':
                            return '<i class="fas fa-times text-danger"></i>';
                        case 'Late':
                            return '<i class="fas fa-clock text-warning"></i>';
                    }
                }

                return '-';
            });
        }

        return $datatable->rawColumns($rawColumns)->make(true);
    }
}
