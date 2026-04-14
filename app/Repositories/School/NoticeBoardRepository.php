<?php
namespace App\Repositories\School;

use App\Models\{Teacher, School, Notification, User, NoticeBoard, StudentEnvelope, Classes};
use App\Repositories\Backend\{ClassRepository};
use App\Repositories\School\BusRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;

use App\Models\NotificationRecipient;
use App\Jobs\SendNotificationJob;

class NoticeBoardRepository
{
    protected $model;
    protected $user;
    protected $ClassRepository;
    protected $BusRepository;

    public function __construct(NoticeBoard $model, User $user, ClassRepository $ClassRepository, BusRepository $BusRepository)
    {
        $this->model = $model;
        $this->user = $user;
        $this->ClassRepository = $ClassRepository;
        $this->BusRepository = $BusRepository;
    }

    public function getNoticBoard()
    {
        $user = auth()->user();

        $query = $this->dataTable(null);

        if ($user->role_id > 2) {
            $query->where('type', 'TEACHER')
                ->where(function ($q) {
                     $userId = auth()->user()->id;
                        $q->whereRaw("FIND_IN_SET(?, send_to)", [$userId])->orWhereNull('send_to');
                });
        }

        $query->orderBy('schedule_at', 'desc');

        return $query->limit(20)
            ->get(['message','notice_type','schedule_at']);
    }

    public function dataTable($request, $is_api = false)
    {
        $query = $this->model->query();

        if ($is_api) {
            $school_id = $request->request_school_id;
        } else {
            $school_id = session('school_id') ?? 0;
        }
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        $query->orderBy('schedule_at','desc');
        return $query;
    }

    public function all()
    {
        return $this->model->orderBy('created_at', 'desc')->get();
    }

    public function getSchoolWise()
    {
        return $this->model
            ->where('school_id', getSchoolId())
            ->orderByRaw("
                CASE
                    WHEN schedule_at >= NOW() THEN 0
                    ELSE 1
                END
            ")
            ->orderBy('schedule_at','desc') //change order by created_at to schedule_at by deepak at 17-03-2026
            // ->orderBy('schedule_at','asc')
            ->get();
    }

    public function getSchoolWiseStudent($request)
    {
        return $this->model
            ->where('school_id', $request->request_school_id)
            ->orderByRaw("
                CASE
                    WHEN schedule_at >= NOW() THEN 0
                    ELSE 1
                END
            ")
            ->orderBy('schedule_at','desc');
    }

    public function allcount()
    {
        $query = $this->model->query();
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        return $query->count();
    }

    public function allActive()
    {
        return $this->model->where(['status' => 1])->orderBy('created_at', 'desc')->get();
    }

    public function findWhere($where)
    {
        return $this->model->where($where)->orderBy('created_at', 'desc')->get();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function updateStatus($request)
    {
        $record = $this->model->find($request->id);
        if ($record) {
            if ($record->status == 2) {
                $record->status = 1;  // inactive
            } else {
                $record->status = 2;
            }
            $record->updated_by = authUserId();
            if ($record->save()) {
                return $record;
            }
        }
        return false;
    }

    public function create($request, $is_api = false)
    {
        return $this->BothMothed($request, null, $is_api);
    }

    private function BothMothed($request, $id = NULL, $is_api = false)
    {
        // print_r($request->all());die;
        DB::beginTransaction();
        try {
            $msg = 'Notice Board Created.';
            if ($id) {
                $db = $this->model->find($id);
                if (!$db) {
                    DB::rollBack();
                    return ['status' => false, 'message' => 'Notice Board Not found.', 'data' => 0];
                }
                $msg = 'Notice Board Updated.';
                $db->updated_by = authUserId();
            } else {
                $db = new $this->model;
                $db->created_by = authUserId();
            }
            $type = strtoupper($request->type);

            $db->type = $type;
            if ($type != 'SCHOOL') {
                $db->student_type = $type == 'STUDENT' ? $request->student_type : NULL;
                if ($type == 'STUDENT') {
                    $raw_send_to = $request->send_to;
                } else {
                    $raw_send_to = $request->send_to_teacher;
                }

                // Force to array safely
                $send_to = [];

                if (is_array($raw_send_to)) {
                    $send_to = array_map('strtoupper', $raw_send_to);
                } elseif (is_string($raw_send_to)) {
                    $send_to = array_map('strtoupper', explode(',', $raw_send_to));
                }


                // Handle 'ALL'
                if (in_array('ALL', $send_to)) {
                    $db->send_to = null;
                } else {
                    $db->send_to = implode(',', $send_to);
                }
            }
            $db->notice_type = $request->notice_type ?? NULL;
            $db->template_id = $request->template_id ?? NULL;
            $db->message = $request->message ?? NULL;

            $send_via_raw = $request->send_via;

            // Force to array safely
            $send_via = [];

            if (is_array($send_via_raw)) {
                $send_via = array_map('strtoupper', $send_via_raw);
            } elseif (is_string($send_via_raw)) {
                $send_via = array_map('strtoupper', explode(',', $send_via_raw));
            }

            // $send_via = is_array($request->send_via) ? array_map('strtoupper', $request->send_via) : [];

            if (in_array('ALL', $send_via)) {
                $db->send_via = null;
            } else {
                $db->send_via = implode(',', $send_via);
            }

            if ($is_api) {
                $school_id = $request->request_school_id;
            } else {
                $school_id = session('school_id') ?? 0;
            }

            $schedule_type = strtoupper($request->schedule_type);
            $db->schedule_type = $schedule_type;
            $db->schedule_at = $schedule_type != 'NOW' ? $request->schedule_at : now();
            $db->school_id = $school_id;
            $db->status = 1;

            if ($request->hasFile('image')) {
                $path = 'uploads/notice-boards/photo';
                $db->image = uploadCompressedImage($request->file('image'), $path,200);
            }

            if ($db->save()) {
                DB::commit();

                $this->sendNotification($request,$db,$id);

                return ['status' => true, 'message' => $msg];
            }
        } catch (Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'Something went wrong'];
        }
    }


    protected function sendNotification($request,$db,$id)
    {

        if ($db) {


            // Create Notification
           if (!$id) {

                $filter = [];
                if($db->type == 'STUDENT')
                {
                    if(!empty($db->student_type) && $db->student_type == 11)
                    {
                        if(!$db->send_to) { $db->type = 'ALL_STUDENT'; } else {
                            $db->type = 'CLASS_WISE';
                            $filter = ['class_ids' => explode(',',$db->send_to)];
                        }
                    }else if(!empty($db->student_type) && $db->student_type == 10) {
                        if($db->send_to) {  
                            $filter = ['bus_ids' => explode(',',$db->send_to)];
                        } 
                        $db->type = 'TRANSPORT_STUDENT';
                    }
                }else if($db->type == 'TEACHER')
                {
                    if(!$db->send_to) { $db->type = 'STAFF'; } else {
                            $filter = ['staff_ids' => explode(',',$db->send_to)];
                        }
                }


                $recipientType = match ($db->type) {
                    'STUDENT' => 'student',
                    'CLASS_WISE' => 'class_wise',
                    'TEACHER' => 'staff',
                    'SCHOOL'  => 'all_student_staff',
                    'TRANSPORT_STUDENT'  => 'transport_student',
                    'HOSTEL_STUDENT'  => 'hostel_student',
                    'STAFF'  => 'staff',
                    'ALL_STUDENT'  => 'all_students',
                    default   => 'all_students',
                };

                app(\App\Services\Notification\NotificationService::class)->send([
                'title' => collect(config('master.notice_type'))
                        ->firstWhere('id', $db->notice_type)['name'] ?? 'Notice',

                'message' => $db->message,

                'message_by' => $db->template_id ? 'TEMPLATE' : 'TEXT',

                'template_id' => $db->template_id ?? null,

                'send_via' => $db->send_via
                    ?  $db->send_via
                    : 'NOTIFICATION_FOR_APP',

                'recipient_type' => $recipientType,

                'mode' => 'SEND',

                'school_id' => $db->school_id,

                'session_id' => $request->request_session_id,

                'timing' => $db->schedule_type === 'NOW' ? 'NOW' : 'LATER',

                'schedule_at' => $db->schedule_type === 'LATER'
                    ? $db->schedule_at
                    : null,

                'filters' => $filter
            ]);
            }
        }
    }

    public function update($id, $request)
    {
        return $this->BothMothed($request, $id);
    }

    public function delete($id)
    {
        $record = $this->model->find($id);
        if ($record) {
            return $record->delete();
        }
        return false;
    }

    public function filters($request, $is_api = false)
    {
        $type = request('id');
        if ($is_api) {
            $school_id = $request->request_school_id;
        } else {
            $school_id = session('school_id') ?? 0;
        }

        $result = [];
        $where = ['student_envelopes.status' => 1, 'student_envelopes.school_id' => $school_id];
        $query = StudentEnvelope::leftJoin('students', 'students.id', 'student_envelopes.student_id')->select(['student_envelopes.id', 'student_envelopes.section_id', 'student_envelopes.session_id', 'student_envelopes.class_id', 'student_envelopes.roll_no', 'students.name', 'students.father_name'])->where($where)->where('students.registration_type', 'Admission');
        if ($type === 8) {
        } else if ($type === 9) {
            $query->where('students.allot_type', 'HOSTALAR');
        } else if ($type === 10) {
            // $query->where('students.allot_type', 'BUS');
            // $query->where('students.allot_type', 'BUS');
        }

        if($type == 10)
        {
            $result = $this->BusRepository->allActiveBuses();
        } else if($type == 11) 
        {
            $result = getSchoolByClass($school_id);
        }else {
            $result = $query->get();
        }

        // $result = $type == 10 ? $BusRouteArr : $query->get();
        // $result = ($type == 11) ? getSchoolByClass($school_id) : $query->get();
        return ['status' => true, 'data' => $result];
    }
}
