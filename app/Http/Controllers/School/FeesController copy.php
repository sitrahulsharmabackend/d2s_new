<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Repositories\Backend\{ClassRepository,SectionRepository,InstallmentRepository,SessionRepository};
use App\Http\Requests\School\StudentRequest;
use App\Repositories\School\FeesRepository;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class FeesController extends Controller
{
    protected $ClassRepository;
    protected $FeesRepository;
    protected $SectionRepository;
    protected $InstallmentRepository;
    protected $SessionRepository;
    public $data = [];

    public function __construct(FeesRepository $FeesRepository,ClassRepository $ClassRepository,SectionRepository $SectionRepository,InstallmentRepository $InstallmentRepository,SessionRepository $SessionRepository)
    {
        $this->ClassRepository = $ClassRepository;
        $this->FeesRepository = $FeesRepository;
        $this->SectionRepository = $SectionRepository;
        $this->InstallmentRepository = $InstallmentRepository;
        $this->SessionRepository = $SessionRepository;
        $this->data['title'] = 'Fees Management';
        $this->data['title'] = 'Class';
        $this->data['headerelements'] = [
            'css' => array(
                'css/select2.min.css',
            ),
            'js' => array(
                'js/select2.min.js','js/fees.js'
            ),
        ];
        $this->data['page_setting']['name'] = 'Assign Fees & Installment';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Fees Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Assign Fees & Installment', 'url' => route('fees.index')];
    }





    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->data['fees_type'] = $this->FeesRepository->getFeesType();
        $this->data['getFeesTypeToClass'] = $this->FeesRepository->getFeesTypeToClass();
        $this->data['type_of_fees_type'] = config('master.type_of_fees_type') ?? [];
        $this->data['assign_class'] =getSchoolByClassSection(session('school_id'));
        $this->data['session_data'] = $this->SessionRepository->allActive();
        return view('school.feeStudent.index', $this->data);
    }

    public function setFeesTypeToClass(Request $request,$id)
    {
         $db = $this->FeesRepository->setFeesTypeToClass($request,$id);
         return response()->json($db);
    }

    public function setFeesAmountToClass(Request $request)
    {
         $db = $this->FeesRepository->setFeesAmountToClass($request);
         return response()->json($db);
    }

    public function sessionByClass(Request $request){
        $db = $this->FeesRepository->sessionByClassFees($request);
        return response()->json($db);
    }

    public function classSectionBy(Request $request){
        $db = $this->FeesRepository->classSectionBy($request);
        return response()->json($db);
    }

    public function classByStudentOld(Request $request){
        $db = $this->FeesRepository->getClassByStudent($request);
        return response()->json($db);
    }

    public function classByStudent(Request $request){
        $db = $this->FeesRepository->getClassByStudentV1($request);
        return response()->json($db);
    }

    public function studentByAmount(Request $request){
        $db = $this->FeesRepository->getStudentByAmount($request);
        return response()->json($db);
    }

    public function setFeesAmountToStudent(Request $request){
        $db = $this->FeesRepository->setFeesAmountToStudent($request);
        return response()->json($db);
    }


    public function feesAmountTable(Request $request)
    {

            $data = $this->FeesRepository->feesAmountDataTable($request);
            $totalRecords = $this->FeesRepository->feesAmountAllcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $data->get()->map(function ($row) {


                    return [
                        'id' => 1,
                        'name' =>'',
                        'name' => '',
                    ];
                }),
            ]);


    }

}
