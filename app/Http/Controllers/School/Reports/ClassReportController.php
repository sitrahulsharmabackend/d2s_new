<?php

namespace App\Http\Controllers\School\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Symfony\Component\HttpFoundation\Request;

class ClassReportController extends Controller
{
    public $data = [];
    public function __construct()
    {
        $this->data['title'] = 'Class Report';

        $this->data['headerelements'] =  ['css' => array(
            'css/select2.min.css',
        ), 'js' => ['js/select2.min.js', 'js/class-report.js']];

        $this->data['page_setting']['name'] = 'Class Report';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Class Report', 'url' => route('school.class-report.index')];
        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('school.class.index', $this->data);
    }


    public function getClassReport(Request $request)
    {
        $data = DB::table('classes')
            ->leftJoin('students', 'students.class_id', '=', 'classes.id')
            ->select(
                'classes.id',
                'classes.class_name',
                DB::raw('COUNT(students.id) as total'),
                DB::raw("SUM(CASE WHEN students.gender = 'male' THEN 1 ELSE 0 END) as male_student"),
                DB::raw("SUM(CASE WHEN students.gender = 'female' THEN 1 ELSE 0 END) as female_student"),
                DB::raw("SUM(CASE WHEN students.status = 1 THEN 1 ELSE 0 END) as active_student"),
                DB::raw("SUM(CASE WHEN students.status = 0 THEN 1 ELSE 0 END) as deactive_student")
            )
            ->groupBy('classes.id', 'classes.class_name');

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                return '<button class="btn btn-sm btn-primary">View</button>';
            })->addColumn('deleted_student', function () {
                return 0;
            })
            ->addColumn('status', function () {
                return 'Active';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
