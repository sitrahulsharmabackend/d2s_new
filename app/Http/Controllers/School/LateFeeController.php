<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\LateFeeRequest;
use App\Http\Resources\InstallmentResource;
use App\Repositories\Backend\{InstallmentRepository};
use App\Repositories\School\{FeesCollectionRepositry, LateFeeRepository};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Yajra\DataTables\DataTables;

class LateFeeController extends Controller
{
    private $FeesCollectionRepositry;
    private $LateFeeRepository;
    private $InstallmentRepository;
    public $data = [];

    public function __construct(LateFeeRepository $LateFeeRepository, InstallmentRepository $InstallmentRepository, FeesCollectionRepositry $FeesCollectionRepositry)
    {
        $this->FeesCollectionRepositry = $FeesCollectionRepositry;
        $this->InstallmentRepository = $InstallmentRepository;
        $this->LateFeeRepository = $LateFeeRepository;

        $this->data['title'] = 'Late Fees';
        $this->data['headerelements'] = ['css' => array(
            'css/select2.min.css',
        ),
            'js' => array(
                'js/select2.min.js',
                'js/late-fees.js?v=' . time(),
            )];
        $this->data['page_setting']['name'] = 'Late Fees';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Fees Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Late Fees', 'url' => route('late-fees.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $installment_data = $this->InstallmentRepository->findSchoolByResource(session('school_id'));

        if ($request->ajax()) {
            $query = $this->LateFeeRepository->dataTable($request);
            $dt = DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('class_name', fn($row) => getSchoolByClassSectionName($row->class_id, session('school_id')))
                ->addColumn('actions', function ($row) {
                    return '';
                });
            $dt->addColumn('installment', function ($row) use ($installment_data) {
                 $html = collect($installment_data)
                    ->map(fn($i) => $i['name']
                        ? "<span>{$i['name']}</span><br>"
                        : '')
                    ->implode('');
                return $html;
            });
            $dt->addColumn('late_fees', function ($row) use ($installment_data) {
                 $items = collect(explode(',', $row->installment_data))
                    ->mapWithKeys(function ($item) {
                        [$id, $due_date,$late_fee] = array_pad(explode(':', $item), 3, null);
                        return [$id => $late_fee];
                    });

                $html = collect($installment_data)
                    ->map(fn($i) => isset($items[$i['installment_id']])
                        ? "<span>{$items[$i['installment_id']]}</span><br>"
                        : '')
                    ->implode('');
                return $html;
            });
            $dt->addColumn('due_dates', function ($row) use ($installment_data) {
                $items = collect(explode(',', $row->installment_data))
                    ->mapWithKeys(function ($item) {
                        [$id, $due_date] = array_pad(explode(':', $item), 3, null);
                        return [$id => $due_date];
                    });

                $html = collect($installment_data)
                    ->map(fn($i) => isset($items[$i['installment_id']])
                        ? "<span>{$items[$i['installment_id']]}</span><br>"
                        : '')
                    ->implode('');
                return $html;
            });
            $rawColumns = ['actions', 'class_name', 'due_dates', 'late_fees', 'installment'];
            // foreach ($installment_data as $installment) {
            //     $colName = 'installment_' . $installment['id'];
            //     $rawColumns[] = $colName;
            //     $dt->addColumn($colName, function ($row) use ($installment) {
            //         $items = explode(',', $row->installment_data);
            //         $html = '';
            //         foreach ($items as $item) {
            //             [$id, $due_date, $late_fee] = explode(':', $item);
            //             if ($id == $installment['installment_id']) {
            //                 $html = '<span class="text-danger fw-bold">Late Fees: ' . ($late_fee ?? 0) . '</span>';
            //                 $html .= '<br>';
            //                 $html .= '<span class="text-primary">Due Date: ' . ($due_date ?? '') . '</span>';
            //             }
            //         }
            //         return $html;
            //     });
            // }

            return $dt
                ->rawColumns($rawColumns)
                ->make(true);
        }

        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        $this->data['installment_data'] = $installment_data;
        // dd($this->data['installment_data'])->toArray(request());
        return view('school.late-fees.index', $this->data);
    }

    // Store a newly created
    public function create()
    {
        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        return view('school.late-fees.form', $this->data);
    }

    // Store a newly created
    public function store(LateFeeRequest $request)
    {
        // return response()->json($request->all());

        $db = $this->LateFeeRepository->store($request);
        return response()->json($db);
    }

    public function classByInstallments(Request $request)
    {
        $db = $this->LateFeeRepository->classByInstallments($request);
        return response()->json($db);
    }

    public function searchByStudent(Request $request)
    {
        $db = $this->LateFeeRepository->classByInstallments($request);
        return response()->json($db);
    }

    public function studentByAmount(Request $request)
    {
        // $db = $this->FeesCollectionRepositry->getStudentByAmount($request);
        $db = $this->FeesCollectionRepositry->getStudentByAmountNew($request);
        return response()->json($db);
    }
}
