<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\FeesRequest;
use App\Repositories\School\{FeesCollectionRepositry};
// use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\{CollectionFeesAmountStudent,CollectionFormalFeesAmountStudent,CollectionFeesInstallmentStudent, School};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendOtpMail;

class FeesCollectionController extends Controller
{
    private $FeesCollectionRepositry;
    public $data = [];

    public function __construct(FeesCollectionRepositry $FeesCollectionRepositry)
    {
        $this->FeesCollectionRepositry = $FeesCollectionRepositry;
        $this->data['title'] = 'Fees Collection';
        $this->data['headerelements'] = ['css' => array(
            'css/select2.min.css',
        ),
            'js' => array(
                'js/select2.min.js',
                'js/fees-collect.js?v=' . time(),
            )];
        $this->data['page_setting']['name'] = 'Fees Collection';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Fees Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Fees Collection', 'url' => route('fees-collection.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->FeesCollectionRepositry->dataTable($request);
            return DataTables::of($query)
                ->addIndexColumn()
                ->filterColumn('name', function($query, $keyword) {
                    $query->where('students.name', 'like', "%{$keyword}%")
                          ->orWhere('students.father_name', 'like', "%{$keyword}%");
                })

                ->editColumn('name', fn($row) => "{$row->name} ({$row->father_name})")
                ->editColumn('class', fn($row) => getSchoolByClassSectionName($row->class_id, $row->section_id, $row->school_id))
                ->addColumn('collect_amount', fn($row) => ($row->collect_amount ?? 0))
                ->addColumn('pending_amount', fn($row) => ($row->student_amount ?? 0) - (($row->collect_amount ?? 0) + ($row->collect_discount ?? 0)))
                ->addColumn('discount_amount', fn($row) =>  ($row->collect_discount ?? 0))
                ->addColumn('action', function ($row) {
                    return '<button type="button"
                            class="btn btn-info btn-sm btn-details"
                            data-id="'.$row->student_id.'">
                            <i class="fas fa-eye"></i>
                        </button>';
                })
                ->rawColumns(['name', 'class', 'collect_amount', 'pending_amount','discount_amount','action'])
                ->make(true);
        }

        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        return view('school.feesCollection.index', $this->data);
    }

    public function sendDeleteOtp()
    {
        $otp = rand(100000,999999);

        session(['delete_otp'=>$otp]);

        $school = School::find(session('school_id'));

        Mail::to($school->email)->send(new SendOtpMail($otp,$school->name));

        return response()->json([
            'status'=>true,
            'message'=>'OTP sent'
        ]);
    }

    public function verifyDeleteOtp(Request $request)
    {
        if(session('delete_otp') == $request->otp){
            return response()->json(['status'=>true]);
        }

        return response()->json(['status'=>false]);
    }

    public function details($id)
    {
        return $this->FeesCollectionRepositry->details($id);
    }

    // Store a newly created
    public function create()
    {
        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        return view('school.feesCollection.form', $this->data);
    }

    public function generateReceipt($id)
    {
        //
        $formal_type = [];
        School::$useImageUrl = true;
        $CollectionFeesAmountStudent = CollectionFeesAmountStudent::with(['student', 'collectionFeesInstallmentStudent'])->where(['transId'=> $id,'school_id'=>session('school_id')])->get()->groupBy('student_id');

        if($CollectionFeesAmountStudent->isEmpty()){
            $CollectionFeesAmountStudent = CollectionFormalFeesAmountStudent::with(['student', 'collectionFeesInstallmentStudent'])->where(['transId'=> $id,'school_id'=>session('school_id')])->get()->groupBy('student_id');
            if($CollectionFeesAmountStudent->isEmpty())
            {
                return abort(404, 'Receipt not found');
            }

            $formal_type = $CollectionFeesAmountStudent->map(function ($item, $key) {
                return  true;  
            });

        }

        $ids = $CollectionFeesAmountStudent->flatten()->pluck('id');

        $lateFees = CollectionFeesInstallmentStudent::whereIn('collection_fees_id',$ids)
            ->groupBy('installment_id')
            ->selectRaw('installment_id, MAX(late_fees) as late_fees')
            ->pluck('late_fees')
            ->sum();

        // print_r($lateFees);die;

        $data = $CollectionFeesAmountStudent->map(function ($item, $key) use($formal_type, $lateFees) {
            $student = $item->first()->student;
            $student_details = $student->student;

            $school = $student->school;
            // $fees = $item->map(function ($fee) {
            //     return [
            //         'title' => $fee->fees_type->name ?? 'N/A',
            //         'amount' => $fee->amount,
            //     ];
            // })->toArray();

            $fees = $item->groupBy(function ($fee) {
                return $fee->fees_type->name ?? 'N/A';
            })
            ->map(function ($rows, $title) {
                return [
                    'title' => $title,
                    'amount' => $rows->sum('amount'),
                ];
            })
            ->values()
            ->toArray();

            $total = $item->sum('amount');
            $amount_words = amountInWords($total);
            
            return [
                'school_name' => $school->name,
                'school_address' => $school->address,
                'school_pincode' => $school->pincode,
                'school_email' => $school->email,
                'school_contact_no' => $school->contact_no,
                'school_website' => $school->website,
                'school_city' => $school->city->name ?? '',
                'school_state' => $school->state->name ?? '',

                'logo' => $school->school_logo,
                'sr_no' => $student_details->sr_no_auto_start,
                'receipt_no' => $school->reciept_no_code.$item->first()->transId,
                'name' => $student_details->name,
                'class' => getSchoolByClassSectionName($student->class_id, $student->section_id, $student->school_id),
                'father' => $student_details->father_name,
                'mother' => $student_details->mother_name,
                'address' => $student_details->address,
                'description' => $item->first()->description,
                'late_fee' => $lateFees,
                'formal_type' => $formal_type,
                'date' => Carbon::parse($item->first()->submit_date)->format('d-m-Y'),
                'fees_details' => $fees,
                'payment_mode' => CollectionFeesAmountStudent::$PAYMENT_MODE[$item->first()->paymentMode] ?? 'N/A',
                'total' => $total,
                'amount_words' => $amount_words . ' Rupees',
                'print_date' => Carbon::parse($item->first()->created_at)->format('d-m-Y'),
            ];
        })->values()->first();

        return view('pdf.receipt-advanced', ['data'=>$data]);

    }

    // Store a newly created
    public function store(FeesRequest $request)
    {
        $db = $this->FeesCollectionRepositry->create($request);
        return response()->json($db);
    }

    public function classByStudent(Request $request)
    {
        $db = $this->FeesCollectionRepositry->getClassByStudent($request);
        return response()->json($db);
    }

    public function searchByStudent(Request $request)
    {
        $db = $this->FeesCollectionRepositry->getSearchByStudent($request);
        return response()->json($db);
    }

    public function delete($id)
    {
        try {
            $deleted = $this->FeesCollectionRepositry->delete($id);

            if ($deleted) {
                return response()->json([
                    'status' => true,
                    'message' => 'Record deleted successfully'
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Record not found'
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong'
            ]);
        }
    }

    public function studentByAmount(Request $request)
    {
        // print_r($request->all());die;
        // if ($request->isMethod('get')) {
        $db = $this->FeesCollectionRepositry->getStudentByAmountNew($request);
        $student = \View::make('school.feesCollection.student-info', ['students' => $db])->render();
        $html = \View::make('school.feesCollection.table-form', ['students' => $db])->render();
        $db = [
            'status' => true,
            'html' => $html,
            'student' => $student,
            'db'=>$db,
            'button_show' => 0
        ];
        return response()->json($db);
    }
}
