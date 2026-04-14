<?php
namespace App\Repositories\School;

use App\Models\{Teacher, School, User, NoticeBoard, StudentEnvelope, Classes};
use App\Repositories\Backend\{ClassRepository};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;

class NoticeBoardRepository
{
    protected $model;
    protected $user;
    protected $ClassRepository;

    public function __construct(NoticeBoard $model, User $user, ClassRepository $ClassRepository)
    {
        $this->model = $model;
        $this->user = $user;
        $this->ClassRepository = $ClassRepository;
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

        return $query;
    }

    public function all()
    {
        return $this->model->orderBy('created_at', 'desc')->get();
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
                $db->image = uploadFile($request->file('image'), $path);
            }

            if ($db->save()) {
                DB::commit();
                return ['status' => true, 'message' => $msg];
            }
        } catch (Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'Something went wrong'];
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
            $query->where('students.allot_type', 'BUS');
        } else if ($type === 10) {
            $query->where('students.allot_type', 'HOSTALAR');
        }

        $result = ($type == 11) ? getSchoolByClass($school_id) : $query->get();

        return ['status' => true, 'data' => $result];
    }
}
