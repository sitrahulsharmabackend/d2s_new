<?php
namespace App\Repositories\School;

use App\Models\{Attendance, StudentEnvelope, ClassAssignSchool};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;
use App\Http\Resources\AttendanceResource;

class AttendanceRepository
{
    protected $model;

    public function __construct(Attendance $model)
    {
        $this->model = $model;
    }

    function getClassByStudent($request, $is_api = false)
    {
        try {
            // $session_id = $request->input('session', 0);
            $section_id = $request->input('section_id', 0);
            $attendance_date = $request->input('date') ?? now()->format('Y-m-d');
            $class_id = $request->input('class_id', 0);
            if ($is_api) {
                $school_id = $request->request_school_id;
                $session_id = $request->request_session_id;
            } else {
                $school_id = session('school_id') ?? 0;
                $session_id = session('session_id') ?? 0;
            }
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $data['school_id'] = $school_id;
            $data['session_id'] = $session_id;
            $data['attendance_date'] = $attendance_date;

            $data['Students'] = $this->getStudents($data,null,$is_api);
            if ($is_api) {
                return ['list' => $data['Students']];
            }
            return ['status' => true, 'data' => $data];
        } catch (Exception $e) {
            if ($is_api) {
                return ['list' => []];
            }
            return ['status' => false, 'message' => 'Something went wrong', 'data' => []];
        }
    }

    public function getStudents($filters = [], $id = null,$is_api = false, $byClassAttendence = null)
    {
        $school_id = $filters['school_id'] ?? session('school_id') ?? 0;
        $session_id = $filters['session_id'] ?? session('session_id') ?? 0;
        $class_id = $filters['class_id'] ?? 0;
        $section_id = $filters['section_id'] ?? 0;
        $attendance_date = $filters['attendance_date'] ?? '';
        $attendance_year = $filters['attendance_year'] ?? '';
        $attendance_month = $filters['attendance_month'] ?? '';

        $query = StudentEnvelope::query();
        if ($attendance_date != '') {
            $query->with(['attendance' => function ($q) use ($attendance_date) {
                $q->whereDate('attendance_date', $attendance_date);
            }]);
        } elseif ($attendance_year != '' && $attendance_month != '') {
            $query->with(['attendance' => function ($q) use ($attendance_year, $attendance_month) {
                $q
                    ->whereYear('attendance_date', $attendance_year)
                    ->whereMonth('attendance_date', $attendance_month);
            }]);
        }

        $query
            ->select([
                'student_envelopes.id as id',
                'student_envelopes.student_id',
                'students.name',
                'students.father_name',
                'student_envelopes.roll_no'
            ])
            ->join('students', 'student_envelopes.student_id', 'students.id');
        $query->where('students.registration_type', 'Admission');

        $query->when($school_id, function ($q) use ($school_id) {
            $q->where('student_envelopes.school_id', $school_id);
        });

        $query->when($class_id, function ($q) use ($class_id) {
            $q->where('student_envelopes.class_id', $class_id);
        });
        $query->when($section_id, function ($q) use ($section_id) {
            $q->where('student_envelopes.section_id', $section_id);
        });
        $query->when($session_id, function ($q) use ($session_id) {
            $q->where('student_envelopes.session_id', $session_id);
        });

        if ($id) {
            $query->where('student_envelopes.id', $id);
            return $query->first();
        }

        $query->orderBy(DB::raw('CAST(student_envelopes.roll_no AS UNSIGNED)'));
        if($is_api){
            return AttendanceResource::collection($query->get());
        }

        if($byClassAttendence){
            $students = $query->get();

            return $students->map(function ($item) {
                return [
                    'student_id' => $item->student_id,
                    'roll_no' => (int) $item->roll_no,
                    'name' => $item->name,
                    'father_name' => $item->father_name,
                    'attendance' => optional($item->attendance->first())->status ?? null,
                ];
            });
        }

        return $query->get();
    }

    public function save($is_api = false)
    {
        if ($is_api) {
            $by_roll = true;
            $section_id = request()->input('section_id', 0);
            $attendance_date = request()->input('date') ?? now()->format('Y-m-d');
            $class_id = request()->input('class_id', 0);
            $status = request('students') ?? [];

            $school_id = request()->input('request_school_id');
        } else {
            $school_id = session('school_id') ?? 0;
            $attendance_date = request('date') ?? now()->format('Y-m-d');
            $class_id = request('class');
            $section_id = request('section_id') ?? 0;
            $status = request('status') ?? [];
            $status_roll_no = request('status_roll_no') ?? [];
            $by_roll = request('by_roll') ?? false;
            if ($by_roll) {
                $status = $status_roll_no;
            }
        }
        $remark = request('remark') ?? [];

        Attendance::where('attendance_date', $attendance_date)
            ->where('class_id', $class_id)
            ->where('section_id', $section_id)
            ->where('school_id',$school_id)
            ->delete();

        // 2️⃣ Prepare bulk insert data
        $insertData = [];
        foreach ($status as $student_id => $att_status) {
            $insertData[] = [
                'school_id' => $school_id,
                'student_id' => $student_id,
                'class_id' => $class_id,
                'section_id' => $section_id,
                'attendance_date' => $attendance_date,
                'status' => $att_status,
                'remark' => $by_roll ? null : $remark[$student_id] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // 3️⃣ Bulk insert all records at once
        if (!empty($insertData)) {
            Attendance::insert($insertData);
        }
        if($is_api){
            return [];
        }
        return ['status' => true, 'message' => 'Attendance saved successfully.'];
    }
}
