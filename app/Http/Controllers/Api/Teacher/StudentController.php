<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\School\{StudentRepository};
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class StudentController extends ApiBaseController
{
    protected $StudentRepository;

    public function __construct(StudentRepository $StudentRepository)
    {
        $this->StudentRepository = $StudentRepository;
    }

    public function findStudent(Request $request)
    {
        $data = $this->StudentRepository->findStudent($request);
        if ($data->isEmpty()) {
            return $this->error('Student not found');
        }

        $result = $data->map(function ($student) {
            return [
                'student_id' => $student['enroll']['id'] ?? null,
                'student_name' => $student['name'] ?? null,
                'father_name' => $student['father_name'] ?? null,
                'mother_name' => $student['mother_name'] ?? null,
                'class' => $student['enroll']['classes']['classes']['name'] ?? null,
                'roll_no' => $student['enroll']['roll_no'] ?? null,
                'contact_no' => $student['contact_no'] ?? null,
            ];
        });

        return $this->success($result);

    }

    public function getStudentByClass(Request $request)
    {
        $params = $request->all();
        $params['school_id'] = $request->request_school_id;
        $result = $this->StudentRepository->findStudent($params);

        return $this->success($result);
    }

    public function studentDetail(Request $request)
    {
        $params = $request->all();
        $params['school_id'] = $request->request_school_id; 
        
        $data = $this->StudentRepository->studentDetail($params);
        
        if (!$data) {
            return $this->error('Student not found');
        }

        $result = [
            "student_id" => $data->id,
            "name"       => $data->student?->name,
            "profile_pic"=> $data->student?->photo,

            "class"      => $data->classes?->classes?->name,
            "section"    => $data->section?->name,
            "roll_no"    => $data->roll_no,

            "parent_details" => [
                "father_name" => $data->student?->father_name,
                "mother_name" => $data->student?->mother_name,
                "address" => $data->student?->address,
                "alternate_contact_no" => $data->student?->alternate_contact_no,
                "contact_no" => $data->student?->contact_no,
            ],

            "academic_profile" => [
                "sr_no"     => $data->student?->sr_no_auto_start,
                "ledger_no" => $data->student?->laser_no,
                "dob"       => $data->student?->dob,
            ],

            "credentials" => [
                "token_no"     => $data->student?->token_no,
                "admission_no" => $data->student?->enquiry_no,
            ]
        ];

        return $this->success($result);

    }
}
