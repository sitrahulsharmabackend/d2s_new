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

class AttendanceController extends ApiBaseController
{
    protected $attendanceRepo;

    public function __construct(AttendanceRepository $attendanceRepo)
    {
        $this->attendanceRepo = $attendanceRepo;
    }

    public function index(Request $request)
    {
        $rules = [
            'id' => 'required|string',  // encrypted subject_id_exam_type
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            ValidationError($validator);
        }

        try {
            [$class_id, $section_id] = explode('_', decrypt_string($request->id));
        } catch (\Exception $e) {
            NotFoundError('Invalid ID');
        }

        $request->merge([
            'class_id' => $class_id,
            'section_id' => $section_id
        ]);

        $list = $this->attendanceRepo->getClassByStudent($request, true);
        return $this->success($list, 'Students lists');
    }

    // Store new suvichar

    public function store(Request $request)
    {
        $rules = [
            'id' => 'required|string',  // encrypted subject_id_exam_type
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            ValidationError($validator);
        }

        try {
            [$class_id, $section_id] = explode('_', decrypt_string($request->id));
        } catch (\Exception $e) {
            NotFoundError('Invalid ID');
        }

        $request->merge([
            'class_id' => $class_id,
            'section_id' => $section_id
        ]);

        $Attendance = $this->attendanceRepo->save(true);
            // $status = request('students') ?? [];

        return $this->success($Attendance, 'Attendance created successfully');
    }

    // Show single suvichar
    public function show($id)
    {
        // try {
        //     $suvichar = $this->suvicharRepo->find($id);
        //     return $this->success($suvichar, 'Suvichar retrieved successfully');
        // } catch (\Exception $e) {
        //     return $this->error('Suvichar not found', 404);
        // }
    }

    // Update suvichar

    public function update(Request $request, $id)
    {
        // $request->validate([
        //     'text' => 'required|string',
        // ]);

        // try {
        //     $suvichar = $this->suvicharRepo->update($id, array_merge(
        //     $request->only(['school_id', 'text']),
        //     ['updated_by' => auth()->user()->id]  // automatically set logged-in user
        // ));
        //     return $this->success($suvichar, 'Suvichar updated successfully');
        // } catch (\Exception $e) {
        //     return $this->error('Suvichar not found', 404);
        // }
    }

    // Delete suvichar

    public function destroy($id)
    {
        // try {
        //     $this->suvicharRepo->delete($id);
        //     return $this->success(null, 'Suvichar deleted successfully');
        // } catch (\Exception $e) {
        //     return $this->error('Suvichar not found', 404);
        // }
    }

    // Api :- view student list with present and absent status data
    // POST /api/students/by-class

    // {
    //   "school_id": "SCH001",
    //   "class_id": "10A",
    //   "section_id": "A",
    //   "attendance_date": "2026-02-14"
    // }

    public function byClass(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'school_id' => 'required|numeric|exists:student_envelopes,school_id',
            'class_id' => 'required|numeric|exists:student_envelopes,class_id',
            'section_id' => 'required|numeric|exists:student_envelopes,section_id',
            'attendance_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = [];
        $data['class_id'] = request('class_id', 0);
        $data['section_id'] = request('section_id', 0);
        $data['school_id'] = request('school_id', 0);
        $data['attendance_date'] = request('attendance_date', 0);


        $students = $this->attendanceRepo->getStudents($data,null,false,true);

        return response()->json([
            'status' => true,
            'message' => 'Students fetched successfully',
            'attendance_date' => $request->attendance_date,
            'count' => $students->count(),
            'data' => $students
        ], 200);
    }
}
