<?php

namespace App\Http\Controllers\Api\Students;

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

class FeesController extends ApiBaseController
{
    private $FeesCollectionRepositry;
    public function __construct(FeesCollectionRepositry $FeesCollectionRepositry) {
        $this->FeesCollectionRepositry = $FeesCollectionRepositry;
    }

    public function index()
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }

        $request = ['session_id' => request('request_session_id'),'school_id' => request('request_school_id'),'class_id' => request('request_class_id'), 'section_id' => request('request_section_id'), 'student_id' => request('request_envelope_id')];

        $list = $this->FeesCollectionRepositry->getStudentByAmountNew($request,true);

        return $this->success(['list'=>$list]);
    }

    //collect fees

    public function collectFees(Request $request)
    {
        $res = $this->FeesCollectionRepositry->savedFees($request);
        return $this->success($res);
    }

    public function paymentInfo(Request $request)
    {
        // $res = $this->FeesCollectionRepositry->paymentInfo($request);
        $schl = \App\Models\School::find($request->request_school_id);
        if($schl)
        {

            return $schl->payment_config ? $this->success(json_decode($schl->payment_config)) : $this->error('Online payment features are not currently available. Please deposit your fees at the school.');
        }
    }
}
