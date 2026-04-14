<?php

namespace App\Http\Controllers\School\Reports;

use App\Http\Controllers\Controller;
use App\Repositories\School\{FeesCollectionRepositry};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;


class FeesReportController extends Controller
{
    protected $FeesCollectionRepositry;
    public $data = [];

    public function __construct(FeesCollectionRepositry $FeesCollectionRepositry)
    {
        $this->FeesCollectionRepositry = $FeesCollectionRepositry;
        $this->data['title'] = 'Fees Report';

        $this->data['headerelements'] =  ['css' => array(
            'css/select2.min.css',
        ), 'js' => ['js/select2.min.js', 'js/receipt-report.js']];

        $this->data['page_setting']['name'] = 'Fees Report';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Fees Report', 'url' => route('fees-report.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->FeesCollectionRepositry->feesReport($request);
            $totalAmount = $query->sum('total_collect_amount');
            return DataTables::of($query)
                ->addIndexColumn()
                ->filterColumn('name', function ($query, $keyword) {
                    $query->where('students.name', 'like', "%{$keyword}%")
                        ->orWhere('students.father_name', 'like', "%{$keyword}%");
                })

                ->editColumn('name', fn($row) => "{$row->name} <br />({$row->father_name})")
                ->editColumn('class', fn($row) => getSchoolByClassSectionName($row->class_id, $row->section_id, $row->school_id))
                ->addColumn('collect_amount', fn($row) => ($row->collect_amount ?? 0))
                ->editColumn('paymentMode', fn($row) => (config('master.PaymentMode')[$row->paymentMode]))
                ->addColumn('discount_amount', fn($row) => ($row->collect_discount ?? 0))
                ->with([
                    'total_amount' => $totalAmount
                ])
                ->rawColumns(['name', 'class', 'collect_amount', 'paymentMode', 'discount_amount'])
                ->make(true);
        }

        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        return view('school.fees-report.index', $this->data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'section_id' => 'required',
        ]);

        $query = $this->FeesCollectionRepositry->feesReport($request);
        $totalAmount = $query->sum('total_collect_amount');
        return response()->json([
            'data' => $query->get(),
            'total_amount' => $totalAmount
        ]);
    }
    public function update(Request $request, $id) {}

    public function destroy($id) {}
}
