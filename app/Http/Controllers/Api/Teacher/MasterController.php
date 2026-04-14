<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Enums\ExamAllType;
use App\Enums\SubjectType;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\School\{TeacherRepository};
use App\Repositories\Backend\{SubjectRepository};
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
        $list = $this->teacherRepo->getClassByTeacher($request);
        return $this->success($list, 'Class list');
    }

    public function subjectMaster(Request $request, SubjectRepository $SubjectRepository)
    {
        $list = $SubjectRepository->getSubjectToClass($request->request_school_id,$request->class_id,$request->section_id);
        // $list = getTeacherSubjects($request->request_teacher_id);
        return $this->success($list, 'Subject list');
    }

    public function classWiseTeacherMaster(Request $request)
    {
        try {
                
            $teacher = $this->teacherRepo->getClassWiseTeacher($request->request_class_id);
            $class = $this->teacherRepo->getSubjectWiseClass($request->request_class_id);
            $viewTeacher = $this->teacherRepo->viewClassWiseTeacher($request->request_class_id);
            return $this->success(['teacher_master'=>$teacher,'class_master'=>$class,'viewTeacher'=>$viewTeacher], 'Teachers list');

        } catch (\Exception $e) {
            return $this->error('Error! '.$e->getMessage());
        }
       
    }

    public function teacherPermission(Request $request)
    {
        $list = $this->teacherRepo->permission($request);
        return $this->success($list, 'permission list');
    }

}
