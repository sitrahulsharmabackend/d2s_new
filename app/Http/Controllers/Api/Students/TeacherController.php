<?php

namespace App\Http\Controllers\Api\Students;

use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Models\{User, Session};
use App\Repositories\Backend\{SubjectRepository};
use App\Repositories\School\{TeacherRepository};
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class TeacherController extends ApiBaseController
{
    protected $TeacherRepository;
    protected $SubjectRepository;

    public function __construct(TeacherRepository $TeacherRepository, SubjectRepository $SubjectRepository)
    {
        $this->TeacherRepository = $TeacherRepository;
        $this->SubjectRepository = $SubjectRepository;
    }

    public function index()
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }
        $data = [];
        $data['class_id'] = request('request_class_id', 0);
        $data['section_id'] = request('request_section_id', 0);
        $data['school_id'] = request('request_school_id', 0);
        $data['session_id'] = request('request_session_id', 0);

        // $data['subject_id'] = $this
        //     ->SubjectRepository
        //     ->getSubjectToClass($data['school_id'], $data['class_id'], $data['section_id'])
        //     ->pluck('subject_id')
        //     ->toArray();

        $list = $this->TeacherRepository->getTeacherByRole($data);

        // print_r($list);die;

        return $this->success($list);
    }
}
