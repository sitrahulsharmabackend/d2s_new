<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Enums\ExamAllType;
use App\Enums\SubjectType;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\School\{FeesCollectionRepositry};
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class FeeReportController extends ApiBaseController
{
    protected $feeRepo;

    public function __construct(FeesCollectionRepositry $feeRepo)
    {
        $this->feeRepo = $feeRepo;
    }

    public function index(Request $request)
    {
         $validator = Validator::make($request->all(), [
            // 'session_id'  => 'required|exists:sessions,id',
            'mode'   => 'required|in:class,date'
        ]);

        if ($validator->fails()) {
            return ValidationError($validator);
        }

        $feeResult = $this->feeRepo->feeReport($request);

        if($request->mode == 'class')
        $data = $feeResult->where('s.school_id', getSchoolId())->where('s.session_id', $request->request_session_id)->where('s.class_id',$request->class_id)->where('s.section_id',$request->section_id)->get();
        else

        $data = $feeResult->where('s.school_id', getSchoolId())->where('s.session_id', $request->request_session_id)->get();

        return $this->success($data);
    }

    public function studentWise(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }

        // print_r($request->all());die;

        $request = ['session_id' => request('request_session_id'),'school_id' => request('request_school_id'),'class_id' => '', 'section_id' => request('request_section_id'), 'student_id' => request('student_id')];

        $result = $this->feeRepo->getStudentByAmountNew($request,true);

        // $data = $result['data']['list'] ?? [];

        // $summary = [
        //     "total" => $data['summery']['total'] ?? 0,
        //     "deposit" => $data['summery']['paid'] ?? 0,
        //     "due" => $data['summery']['due'] ?? 0
        // ];

        // $installments = collect($data['installment'] ?? [])->map(function ($item) {
        //     return [
        //         "name" => $item['name'] ?? '',
        //         "total" => $item['amount'] ?? 0,
        //         "due" => $item['due'] ?? 0,
        //         "date" => $item['due_date'] ?? ''
        //     ];
        // })->values();

        // $fees_breakdown = collect($data['fee_assignments'] ?? [])->map(function ($item) {
        //     return [
        //         "type" => $item['fee_type_name'] ?? '',
        //         "total" => $item['amount'] ?? 0,
        //         "deposit" => $item['collect_amount'] ?? 0,
        //         "due" => $item['due_amount'] ?? 0
        //     ];
        // })->values();


        // $response = [
        //     "status" => true,
        //     "summary" => $summary,
        //     "installments" => $installments,
        //     "fees_breakdown" => $fees_breakdown,
        //     "recent_transactions" => $data['recent_transactions']
        // ];


        return $this->success(['list'=>$result]);
    }
}