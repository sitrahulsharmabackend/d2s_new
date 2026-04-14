<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Enums\ExamAllType;
use App\Enums\SubjectType;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\School\{TeacherRepository};
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class MasterController extends ApiBaseController
{
    protected $teacherRepo;

    public function __construct(TeacherRepository $teacherRepo)
    {
        $this->teacherRepo = $teacherRepo;
    }

    public function classMaster(Request $request)
    {
        // request()->merge(['type' => 'homework/attendance']);

        $list = $this->teacherRepo->getTeacherByClass($request->request_teacher_id);
        return $this->success($list, 'Class list');
    }

    public function subjectMaster(Request $request)
    {
        $list = getTeacherSubjects($request->request_teacher_id);
        return $this->success($list, 'Subject list');
    }

}
