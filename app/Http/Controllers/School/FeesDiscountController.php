<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\AssignFeesTypeClassRequest;
use App\Http\Requests\School\StudentRequest;
use App\Repositories\Backend\{ClassRepository, SectionRepository, InstallmentRepository, SessionRepository};
use App\Repositories\School\FeesRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeesDiscountController extends Controller
{
    protected $ClassRepository;
    protected $FeesRepository;
    protected $SectionRepository;
    protected $InstallmentRepository;
    protected $SessionRepository;
    public $data = [];

    public function __construct(FeesRepository $FeesRepository, ClassRepository $ClassRepository, SectionRepository $SectionRepository, InstallmentRepository $InstallmentRepository, SessionRepository $SessionRepository)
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
                'js/select2.min.js', 'js/fees-discount-new.js', 'js/fees-discount.js'
            ),
        ];
        $this->data['page_setting']['name'] = 'Discount';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Fees Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Discount', 'url' => route('fees-discount.index')];
    }

    function typeClassAjax()
    {
        return $this->FeesRepository->typeClassAjax();
    }

    function formTypeClassAjax($id = null)
    {
        $this->data['id'] = $id;
        $sec = $id ? null : 1;
        $this->data['fees_type'] = $this->FeesRepository->getFeesType($sec, $id);
        $this->data['type_of_fees_type'] = config('master.type_of_fees_type') ?? [];
        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        $form_data = collect([]);

        if ($id) {
            $form_data = $this->FeesRepository->getFeesTypeToClass($id);
        }
        $this->data['form_data'] = $form_data;

        return view('school.feeStudentDiscount.form', $this->data);
    }

    function formTypeClassLock($id)
    {
        $db = $this->FeesRepository->formTypeClassLock($id);
        return response()->json($db);
    }

    function formTypeAssignClassLock($id)
    {
        $db = $this->FeesRepository->formTypeAssignClassLock($id);
        return response()->json($db);
    }

    function formTypeAssignClassAjax($id = null)
    {
        $this->data['id'] = $id;
        $user = '';
        $session_id = session('session_id');
        // if ($id) {
            $user = \App\Models\Student::find($id);
        //     $session_id = $user->admission_year ?? $session_id;
        // }

        $this->data['user'] = $user;
        $this->data['session'] = \App\Models\Session::find($session_id);
        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        return view('school.feeStudentDiscount.amount-class-form', $this->data);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->data['session'] = \App\Models\Session::first();

        $this->data['fees_type'] = $this->FeesRepository->getFeesType();
        $this->data['installmentData'] = $this->FeesRepository->installmentData();
        $this->data['getFeesTypeToClass'] = $this->FeesRepository->getFeesTypeToClass();
        $this->data['type_of_fees_type'] = config('master.type_of_fees_type') ?? [];
        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        $this->data['session_data'] = $this->SessionRepository->allActive();

        return view('school.feeStudentDiscount.index', $this->data);
    }

    public function setFeesTypeToClass(AssignFeesTypeClassRequest $request, $id = null)
    {
        $db = $this->FeesRepository->setFeesTypeToClass($request, $id);
        return response()->json($db);
    }

    public function setFeesAmountToClass(Request $request, $id = null)
    {
        $db = $this->FeesRepository->setFeesAmountToClass($request);
        return response()->json($db);
    }

    // public function sessionByClass(Request $request)
    // {
    //     return  $this->FeesRepository->sessionByClassFeesAjax($request);
    // }

    public function sessionByClass(Request $request)
    {
        $db = $this->FeesRepository->sessionByClassFees($request);
        return response()->json($db);
    }

    public function classByStudentAjax(Request $request)
    {
        return $this->FeesRepository->getClassByStudentAjax($request);
    }

    public function classSectionBy(Request $request)
    {
        $db = $this->FeesRepository->classSectionBy($request);
        return response()->json($db);
    }

    public function classByStudentOld(Request $request)
    {
        return $this->FeesRepository->sessionByClassFeesAjax($request);
        $db = $this->FeesRepository->getClassByStudent($request);
        return response()->json($db);
    }

    public function classByStudents(Request $request)
    {
        $is_call = request('is_call', false);
        if ($is_call) {
            $db = $this->FeesRepository->getClassByStudentV1($request);
            return response()->json($db);
        }
        return $this->FeesRepository->sessionByClassFeesDiscountAjax($request);
    }

    public function classByStudent(Request $request)
    {
        try {
            $is_call = request('is_call', false);
            if ($is_call) {
                $db = $this->FeesRepository->getClassByStudentV2($request);
                $html = \View::make('school.feeStudentDiscount.table', ['students' => $db])->render();
                return response()->json(['html' => $html, 'status' => true, 'button_show' => count($db) > 0]);
            }
            return $this->FeesRepository->sessionByClassFeesDiscountAjax($request);
        } catch (\Exception $e) {
            return ['status' => false, 'message' => 'Something went wrong', 'data' => []];
        }
    }

    public function studentByAmount(Request $request)
    {
        $db = $this->FeesRepository->getStudentByAmount($request);
        return response()->json($db);
    }

    public function setFeesAmountToStudent(Request $request)
    {
        $db = $this->FeesRepository->setFeesAmountDiscountToStudent($request);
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
                    'name' => '',
                    'name' => '',
                ];
            }),
        ]);
    }
}
