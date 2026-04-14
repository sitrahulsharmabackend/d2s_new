<?php

namespace App\Http\Controllers\School\Reports;

use App\Http\Controllers\Controller;
use Dflydev\DotAccessData\Data;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class StudentReportController extends Controller
{
    public $data = [];
    public function __construct()
    {
        $this->data['students'] = [];
        $this->data['title'] = 'Student Report';

        $this->data['headerelements'] =  ['css' => array(
            'css/select2.min.css',
        ), 'js' => ['js/select2.min.js', 'js/student-report.js']];

        $this->data['page_setting']['name'] = 'Student Report';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Student Report', 'url' => route('school.student-report.index')];
        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return view('school.student_report.index', $this->data);
    }

    public function getStudentsReport(Request $request)
    {
        $students = DB::table('students')
    ->leftJoin('classes', 'classes.id', '=', 'students.class_id')
    ->leftJoin('sections', 'sections.id', '=', 'students.section_id')
    ->select(
        'students.id',
        'students.laser_no',
        'students.roll_no',
        'students.aadhar_no',
        'students.exam_roll_no',
        'students.name',
        'students.father_name',
        'students.mother_name',
        'students.contact',
        'students.gender',
        'students.dob',
        // 'students.admission_date',
        'students.admission_year',
        'students.address',
        'students.email',
        'students.blood_group',
        'students.religion',
        // 'students.pen_no',
        // 'students.rte_type',
        'students.social_category',
        'students.token_no',
        // 'students.password',
        'students.rural_urban',
        DB::raw("CONCAT(classes.name, ' - ', sections.name) as class_section"),
        'sections.name as section_name'
    )
    ->where('students.school_id', session('school_id'));

        // filters
        if ($request->class_id) {
            $students->where('students.class_id', $request->class_id);
        }

        if ($request->section_id) {
            $students->where('students.section_id', $request->section_id);
        }

        return DataTables::of($students)
            ->addIndexColumn()
            ->addColumn('picture', function ($row) {
                return '<img src="' . asset('images/default-profile.png') . '" style="width:50px;height:50px;" />';
            })
            ->addColumn('action', function ($row) {
                return '<button class="btn btn-sm btn-primary">View</button>';
            })
            ->rawColumns(['picture', 'action'])
            ->make(true);
    }
}
