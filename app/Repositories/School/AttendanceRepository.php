<?php
namespace App\Repositories\School;

use App\Models\{Attendance, StudentEnvelope, ClassAssignSchool, Session};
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
                'students.contact_no',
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
                    'contact_no' => $item->contact_no,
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
            $status_roll_no = [];
            $school_id = request()->input('request_school_id');
        } else {
            $school_id = session('school_id') ?? 0;
            $attendance_date = request('date') ?? now()->format('Y-m-d');
            $class_id = request('class');
            $section_id = request('section_id') ?? 0;
            $status = request('status') ?? [];
            $status_roll_no = request('status_roll_no') ?? [];
            $by_roll = request('by_roll') ?? false;
            // if ($by_roll) {
            //     $status = $status_roll_no;
            // }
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

            $status = $status_roll_no[$student_id] ?? $att_status;

            $insertData[] = [
                'school_id' => $school_id,
                'student_id' => $student_id,
                'class_id' => $class_id,
                'section_id' => $section_id,
                'attendance_date' => $attendance_date,
                'status' => $status,
                'remark' => $by_roll ? null : $remark[$student_id] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (strtolower($status) == 'absent') {
                 $name = app(\App\Models\StudentEnvelope::class)->with('student')->where('id',$student_id)->first();
                $db = (object) [
                    'type' => 'STUDENT',
                    'title' => 'Attendance', 
                    'message' => 'Hi '.$name->student?->name.' you are absent today. Thanks. '.config('app.name').'.',
                    'template_id' => null,
                    'send_via' => null,
                    'schedule_type' => 'NOW',
                    'schedule_at' => null,
                    'school_id' => $school_id,
                    'session_id' => request('request_session_id'),
                    'filter' => [ 'student_ids' => [$student_id]]
                ];

                sendNotification($db);
            }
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

    public function attendanceReport($request)
    {
        $year  = date('Y');
        $month = $request->month;

        $startDate = Carbon::create($year, $month, 1);
        $endDate   = $startDate->copy()->endOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        $days = range(1, $daysInMonth);

        $students = StudentEnvelope::with([
            'student',
            'attendance' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('attendance_date', [
                    $startDate->startOfDay(),
                    $endDate->endOfDay()
                ]);
            }
        ])->where([
            'school_id'  => $request->school_id,
            'class_id'   => $request->class_id,
            'section_id' => $request->section_id,
            'session_id' => $request->session_id,
        ])
        ->orderBy('roll_no')->get();

         $studentData = [];

        foreach ($students as $envelope) {

            // Key attendance by formatted Y-m-d
            $attendanceByDate = $envelope->attendance
                ->keyBy(function ($item) {
                    return Carbon::parse($item->attendance_date)->format('Y-m-d');
                });

            $monthlyAttendance = [];

            for ($day = 1; $day <= $daysInMonth; $day++) {

                $date = Carbon::create($year, $month, $day)->format('Y-m-d');

                $status = $attendanceByDate[$date]->status ?? null;

                // Convert full words to short codes if needed
                $monthlyAttendance[(string)$day] = match ($status) {
                    'Present' => 'P',
                    'Absent'  => 'A',
                    'Holiday' => 'H',
                    default   => 'N' // Not marked
                };
            }

            $studentData[] = [
                'student_id' => (string) $envelope->student_id,
                'roll_no'    => (int) $envelope->roll_no,
                'name'       => $envelope->student->name ?? '',
                'attendance' => $monthlyAttendance
            ];
        }

        $data = [
            'days'     => $days,
            'students' => $studentData
        ];
        return $data;
    }

    public function dayWiseAbsendReport($request)
    {
        $date = Carbon::parse($request->date)->format('Y-m-d');

        // $assignClasses = auth()->user()?->teacher?->class_assign_teacher->pluck('class_id')->unique()->toArray();

        $students = StudentEnvelope::with('student')
            // ->whereIn('class_id', $assignClasses)
            ->where([
                'school_id'  => $request->request_school_id
            ])
            ->whereHas('attendance', function ($q) use ($date,$request) {
                $q->whereDate('attendance_date', $date)->where('school_id',$request->request_school_id)
                   ->where('status', 'Absent');
            })
            ->orderBy('class_id')
            ->orderBy('roll_no')
            ->get();


        $classData = [];

        foreach ($students->groupBy('class_id') as $classId => $classStudents) {
            $classData[] = [
                'class_name' => $classStudents->first()->classes->classes->name ?? '',
                'students' => $classStudents->map(function ($item) {

                    return [
                        'student_id'    => $item->student_id,
                        'roll_no'       => $item->roll_no,
                        'student_name'  => $item->student->name ?? '',
                        'father_name'   => $item->student->father_name ?? '',
                        'parent_mobile' => $item->student->contact_no ?? ''
                    ];

                })->values()
            ];
        }

        return [
            'classes' => $classData
        ];
    }

    public function dayWiseAbsendReport_V1($request)
    {
        $date = \Carbon\Carbon::parse($request->date)->format('Y-m-d');

        $students = StudentEnvelope::with(['student', 'section'])
            ->where([
                'school_id'  => $request->request_school_id
            ])
            ->whereHas('attendance', function ($q) use ($date, $request) {
                $q->whereDate('attendance_date', $date)
                  ->where('school_id', $request->request_school_id)
                  ->where('status', 'Absent');
            })
            ->orderBy('class_id')
            ->orderBy('section_id')
            ->orderBy('roll_no')
            ->get();

        $classData = [];

        foreach ($students->groupBy('class_id') as $classId => $classStudents) {

            $sections = [];

            foreach ($classStudents->groupBy('section_id') as $sectionId => $sectionStudents) {

                $sections[] = [
                    'section_name' => $sectionStudents->first()->section->name ?? '',
                    'students' => $sectionStudents->map(function ($item) {
                        return [
                            'student_id'    => $item->student_id,
                            'roll_no'       => $item->roll_no,
                            'student_name'  => $item->student->name ?? '',
                            'father_name'   => $item->student->father_name ?? '',
                            'parent_mobile' => $item->student->contact_no ?? ''
                        ];
                    })->values()
                ];
            }

            $classData[] = [
                'class_name' => $classStudents->first()->classes->classes->name ?? '',
                'sections'   => $sections
            ];
        }

        return [
            'classes' => $classData
        ];
    }

    // public function studentWiseReport($data)
    // {

    //     $session = Session::find($data['request_session_id'])->name;
    //     // example: 2024-25

    //     [$startYear, $endYear] = explode('-', $session);

    //     $startDate = Carbon::create($startYear, 3, 1);
    //     // echo $session;die;
    //     // $endDate   = Carbon::create("20".$endYear, 2, 31);
    //     $endDate = Carbon::create("20".$endYear, 2, 1)->endOfMonth();
    //     $attendance = Attendance::where([
    //         'school_id' => $data['request_school_id'],
    //         'student_id' => $data['student_id']
    //     ])
    //     ->whereBetween('attendance_date', [$startDate, $endDate])
    //     ->get()
    //     ->keyBy(function ($item) {
    //         return Carbon::parse($item->attendance_date)->format('Y-m-d');
    //     });

    //     $months = [
    //         4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',
    //         10=>'October',11=>'November',12=>'December',1=>'January',2=>'February',3=>'March'
    //     ];

    //     $result = [];

    //     foreach ($months as $monthNum => $monthName) {

    //         $records = $attendance[$monthNum] ?? collect();

    //         $present = $records->where('status','Present')->count();
    //         $absent  = $records->where('status','Absent')->count();
    //         $total   = $present + $absent;

    //         $percentage = $total > 0 ? round(($present/$total)*100,2) : 0;

    //         $result[] = [
    //             'month' => $monthName,
    //             'present' => $present,
    //             'total_days' => $total,
    //             'absent' => $absent,
    //             'percentage' => $percentage
    //         ];
    //     }

    //     return [
    //         'data' => $result
    //     ];
    // }

    public function studentWiseReport($data)
    {
        $session = Session::find($data['request_session_id'])->name;

        [$startYear, $endYear] = explode('-', $session);

        $startDate = \Carbon\Carbon::create($startYear, 3, 1);
        $endDate   = \Carbon\Carbon::create("20{$endYear}", 2, 1)->endOfMonth();

        $attendance = Attendance::where([
            'school_id' => $data['request_school_id'],
            'student_id' => $data['student_id']
        ])
        ->whereBetween('attendance_date', [$startDate, $endDate])
        ->get();

        $result = [];

        $current = $startDate->copy();

        while ($current <= $endDate) {

            $monthNum  = $current->month;
            $monthName = $current->format('F');

            // ✅ month-wise + sunday skip
            $records = $attendance->filter(function ($item) use ($monthNum) {

                $date = \Carbon\Carbon::parse($item->attendance_date);

                return $date->month == $monthNum && !$date->isSunday();
            });

            $present = $records->where('status','Present')->count();
            $absent  = $records->where('status','Absent')->count();

            // ✅ total days WITHOUT sunday
            $total = $present + $absent;

            $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;

            $result[] = [
                'month' => $monthName,
                'present' => $present,
                'absent' => $absent,
                'total_days' => $total,
                'percentage' => $percentage
            ];

            $current->addMonth();
        }

        return [
            'data' => $result
        ];
    }
}
