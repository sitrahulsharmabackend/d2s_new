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
        if($db['status'])
        {
            return $this->success([], 'Circular Created Successfully');
        }
        return $this->success($db['message']);
    }

     public function index(Request $request)
    {
        $request->merge([ 'audience' => ['TEACHER','SCHOOL']]);
        $db = $this->NoticeBoardRepository->getSchoolWiseStudent($request)->whereIn('type',['TEACHER','SCHOOL'])->get()->map(function ($row) use($request) {

                $ids = explode(',', $row->send_to);
                $users = \App\Models\Teacher::whereIn('user_id', $ids)->where('school_id', getSchoolId())
                            ->get(['user_id as id', 'first_name as name']);

                    if (empty($row->send_to)) {
                        return [
                            'id' => $row->id,
                            'title' => collect(config('master.notice_type'))
                                        ->firstWhere('id', $row->notice_type)['name'] ?? '',

                    'type'            => $row->type,
                    'target_audience' => collect(config('master.student_type'))->firstWhere('id', $row->student_type)['name'] ?? ($row->type == 'SCHOOL' ? 'ALL' : ''),
                    'audience' => count($users) > 0 ? $users : 'ALL',
                            'message' => $row->message,
                            'image' => $row->image ? url($row->image) : '',
                            'schedule_at' => $row->schedule_at
                                ? \Carbon\Carbon::parse($row->schedule_at)->format('d-m-Y')
                                : null,
                            'created_at' => optional($row->created_at)->format('d-m-Y'),
                        ];
                    }

                    $ids = explode(',', $row->send_to);
                    if (!in_array($request->request_teacher_user_id, $ids)) {
                        return null;
                    }

               return [
                    'id'              => $row->id,
                    'title'           =>  collect(config('master.notice_type'))->firstWhere('id', $row->notice_type)['name'],

                    'type'            => $row->type,
                    'target_audience' => collect(config('master.student_type'))->firstWhere('id', $row->student_type)['name'] ?? ($row->type == 'SCHOOL' ? 'ALL' : ''),
                    'audience' => count($users) > 0 ? $users : 'ALL',
                    'message'       => $row->message,
                    'image'         => $row->image ? url($row->image) : '',
                    'schedule_at' =>  $row->schedule_at
                ? Carbon::parse($row->schedule_at)->format('d-m-Y')
                : null,
            'created_at'  => optional($row->created_at)->format('d-m-Y'),
                ];
            })->filter()->values();
        return $this->success($db, 'Circular list');
    }

    public function circluarByTeacher(Request $request)
    {
        $db = $this->NoticeBoardRepository
            ->getSchoolWiseStudent($request)
            ->where('created_by', $request->request_teacher_user_id)
            ->get()
            ->map(function ($row) use ($request) {

                $ids = explode(',', $row->send_to);

                // Skip if teacher not in send_to
                // if (!in_array($request->request_teacher_id, $ids)) {
                //     return null;
                // }

                $users = \App\Models\Teacher::whereIn('user_id', $ids)
                    ->where('school_id', getSchoolId())
                    ->get(['user_id as id', 'first_name as name']);

                return [
                    'id' => $row->id,
                    'title' => collect(config('master.notice_type'))
                                ->firstWhere('id', $row->notice_type)['name'] ?? '',

                    'type' => $row->type,

                    'target_audience' => collect(config('master.student_type'))
                            ->firstWhere('id', $row->student_type)['name']
                            ?? ($row->type == 'SCHOOL' ? 'ALL' : ''),

                    'audience' => $users->count() > 0 ? $users : 'ALL',

                    'message' => $row->message,
                    'image' => $row->image ? url($row->image) : '',

                    'schedule_at' => $row->schedule_at
                        ? \Carbon\Carbon::parse($row->schedule_at)->format('d-m-Y')
                        : null,

                    'created_at' => optional($row->created_at)->format('d-m-Y'),
                ];
            })
            ->filter() // 🔥 IMPORTANT: remove null values
            ->values(); // reset index

        return $this->success($db, 'Circular list');
    }
}
