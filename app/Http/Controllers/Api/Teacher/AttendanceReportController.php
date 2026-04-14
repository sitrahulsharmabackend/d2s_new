<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Enums\ExamAllType;
use App\Enums\SubjectType;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\School\{AttendanceRepository};
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AttendanceReportController extends ApiBaseController
{
    protected $attendanceRepo;

    public function __construct(AttendanceRepository $attendanceRepo)
    {
        $this->attendanceRepo = $attendanceRepo;
    }

    public function index(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'school_id'  => 'required|exists:schools,id',
            'class_id'   => 'required',
            'section_id' => 'required',
            'session_id' => 'required',
            'month'      => 'required|integer|min:1|max:12',
        ]);

        if ($validator->fails()) {
            return ValidationError($validator);
        }

        $AttendanceResult = $this->attendanceRepo->attendanceReport($request);

        return $this->success($AttendanceResult);
    }

    public function dateWise(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date'      => 'required|date',
        ]);

        if ($validator->fails()) {
            return ValidationError($validator);
        }

        
    }

    public function dateWiseAbsent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date'      => 'required|date',
        ]);

        if ($validator->fails()) {
            return ValidationError($validator);
        }


        $AttendanceResult = $this->attendanceRepo->dayWiseAbsendReport($request);
         return $this->success($AttendanceResult);
    }

    public function dateWiseAbsent_V1(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date'      => 'required|date',
        ]);

        if ($validator->fails()) {
            return ValidationError($validator);
        }


        $AttendanceResult = $this->attendanceRepo->dayWiseAbsendReport_V1($request);
         return $this->success($AttendanceResult);
    }

    public function studentWise(Request $request)
    {
        $validator = Validator::make($request->all(), [
             'student_id' => 'required|exists:student_envelopes,student_id',
        ]);

        if ($validator->fails()) {
            return ValidationError($validator);
        }


        $AttendanceResult = $this->attendanceRepo->studentWiseReport($request);
         return $this->success($AttendanceResult);
    }
}