<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Enums\ExamAllType;
use App\Enums\SubjectType;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\School\{TeacherRepository, NoticeBoardRepository, StudentRepository, NoticeBoardTemplatesRepositry};
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Http\Requests\School\NoticeBoardRequest;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class CircularController extends ApiBaseController
{
    protected $NoticeBoardRepository;
    protected $TeacherRepository;
    protected $NoticeBoardTemplatesRepositry;
    protected $StudentRepository;

    public function __construct(NoticeBoardRepository $NoticeBoardRepository, TeacherRepository $TeacherRepository, NoticeBoardTemplatesRepositry $NoticeBoardTemplatesRepositry, StudentRepository $StudentRepository)
    {
        $this->NoticeBoardRepository = $NoticeBoardRepository;
        $this->TeacherRepository = $TeacherRepository;
        $this->NoticeBoardTemplatesRepositry = $NoticeBoardTemplatesRepositry;
        $this->StudentRepository = $StudentRepository;
    }

    function masters(Request $request)
    {
        $school_id = $request->request_school_id;
        $list = [];
        $list['type'] = config('master.type');
        $list['schedule_typetype'] = config('master.schedule_type');
        $list['send_via_notice'] = config('master.send_via_notice');
        $list['notice_type'] = config('master.notice_type');
        $list['student_type'] = config('master.student_type');

        $list['Class'] = getSchoolByClassSection($school_id);
        $list['teachers_data'] = $this->TeacherRepository->allActive(true);
        $list['student_data'] = $this->StudentRepository->allActiveStudent($school_id);
        $list['template_data'] = $this->NoticeBoardTemplatesRepositry->findWhere(['status' => 1, 'school_id' => $school_id]);

        return $this->success($list, 'Circular Master');
    }

    public function filters(Request $request)
    {
        $db = $this->NoticeBoardRepository->filters($request, true);
        return $this->success($db, 'Circular Master');

    }

    public function store(NoticeBoardRequest $request)
    {
        $db = $this->NoticeBoardRepository->create($request,true);
        return $this->success($db, 'Circular Created Successfully');

    }

     public function index(Request $request)
    {
        $db = $this->NoticeBoardRepository->dataTable($request,true)->get()->map(fn ($row) => [
        'id'            => $row->id,
        'message'       => $row->message,
        'image'         => $row->image ?? '',
        'schedule_at' =>  $row->schedule_at
    ? Carbon::parse($row->schedule_at)->format('d-m-Y')
    : null,
'created_at'  => optional($row->created_at)->format('d-m-Y'),
    ]);;
        return $this->success($db, 'Circular list');
    }
}
