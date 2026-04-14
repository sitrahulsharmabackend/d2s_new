<?php

namespace App\Repositories\School;

use App\Enums\ExamAllType;
use App\Models\ExamSchedule;
use App\Models\ExamScheduleSubject;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;
use DB;

class ExamScheduleRepository
{
    protected $model;

    public function __construct(ExamSchedule $model)
    {
        $this->model = $model;
    }

    public function getExamAllType()
    {
        return ExamAllType::list();
    }

    public function dataTable($request, $is_api = false)
    {
        $db = $this
            ->model
            ->query();

        $school = $is_api ? $request->request_school_id : session('school_id');
        $session_id = $is_api ? $request->request_session_id : session('session_id');
        $db->where('exam_schedules.school_id', $school);

        $db->where('exam_schedules.session_id', $session_id);
        // $session_id = getSessionId();

        $dateFilter = $request->input('date_filter');
        $exam_filter = $is_api ? $request->exam_id : $request->input('exam_filter');
        $classFilter = $request->input('class_filter');
        $db->when($exam_filter, function ($query) use ($exam_filter) {
            return $query->where('exam_schedules.exam_id', $exam_filter);  // Replace 'date_column' with actual column name in DB
        });

        $classId = $sectionId = 0;
        // Break the class_filter into class_id and section_id
        if ($classFilter && !$is_api) {
            [$classId, $sectionId] = explode('_', $classFilter);
        }

        if ($is_api) {
            $classId = $request->request_class_id;
            $sectionId = $request->request_section_id;
        }

        $db
            ->when($dateFilter, function ($query) use ($dateFilter) {
                return $query->whereDate('exam_schedules.exam_date', $dateFilter);  // Replace 'date_column' with actual column name in DB
            });

        //             DB::raw("
        // COALESCE(
        //     NULLIF(
        //         CASE class_assign_schools.pattern
        //             WHEN 'ORDINAL' THEN classes.ordinal_name
        //             WHEN 'ROMAN_NUMBER' THEN classes.roman_name
        //             WHEN 'CARDINAL' THEN classes.cardinal_name
        //             ELSE classes.name
        //         END
        //     , ''),
        //     NULLIF(classes.ordinal_name, ''),
        //     NULLIF(classes.roman_name, ''),
        //     NULLIF(classes.cardinal_name, '')
        // ) AS name
        // ")
        if ($request->wise_filter == 2 || $is_api) {
            $db->select('exam_schedule_subjects.subject_id', 'exam_schedule_subjects.exam_type', 'exam_schedules.id', 'exam_schedule_subjects.class_id', 'exam_schedule_subjects.section_id', 'exam_schedules.exam_date', 'exam_schedules.exam_id', 'subjects.name as subject_name', 'exam_schedules.time_to', 'exam_schedules.time_from');
            $db->join('exam_schedule_subjects', 'exam_schedule_subjects.exam_schedule_id', '=', 'exam_schedules.id');
            $db->Leftjoin('subjects', 'subjects.id', '=', 'exam_schedule_subjects.subject_id');
            if (!empty($classId)) {
                $db
                    ->where('exam_schedule_subjects.class_id', $classId)
                    ->where('exam_schedule_subjects.section_id', $sectionId);
            }

            if ($is_api) {

                return $db->get()->map(function ($item) {
                    $exam_type = ExamAllType::nameById($item->exam_type) ?? '';

                    $items = [
                        'subject_id' => $item->subject_id,
                        'exam_type' => $exam_type,
                        'exam_date' =>$item->exam_date ? Carbon::parse($item->exam_date)->format('d M') :'',  // e.g., 22-01-2026
                        'exam_year' =>$item->exam_date ? Carbon::parse($item->exam_date)->format('Y') :'',  // e.g., 22-01-2026
                        'exam_day' =>$item->exam_date ? strtoupper(Carbon::parse($item->exam_date)->format('D')) :'',  // e.g., 22-01-2026
                        'time_from' =>$item->time_from ? Carbon::parse($item->time_from)->format('h:i A'):'',  // e.g., 09:30 AM
                        'time_to' =>$item->time_to ?  Carbon::parse($item->time_to)->format('h:i A') :'',
                        'subject_name' => $item->subject_name,
                    ];
                    return $items;
                });
            }

            return DataTables::of($db)
                ->addIndexColumn()
                ->addColumn('exam_id', function ($row) {
                    return $row->exam->name ?? '';
                })
                ->addColumn('class_id', function ($row) {
                    return Carbon::parse($row->time_from)->format('h:i A')
                        . ' to ' . Carbon::parse($row->time_to)->format('h:i A');
                })
                ->addColumn('subject_id', function ($row) {
                    return Carbon::parse($row->exam_date)->format('Y-M-d');
                })
                ->addColumn('status', function ($row) {
                    return '';
                    // $cls = $row->status == 1 ? 'success' : 'danger';
                    // $status = $row->status == 1 ? 'Active' : 'Inactive';

                    // return '<a href="javascript:void(0);" id="status-update"
                    //         data-id="' . $row->id . '"
                    //         data-action="' . route('exam-schedule.status') . '">
                    //         <span class="badge badge-' . $cls . '">' . $status . '</span>
                    //     </a>';
                })
                ->addColumn('action', function ($row) {
                    return '';

                    $deleteForm = '<button type="button" class="btn btn-sm btn-danger delete-btn" data-ajax_url="' . route('exam-schedule.destroy', $row->id) . '"><i class="fas fa-trash-alt"></i></button>';

                    return $deleteForm;
                })
                ->addColumn('exam_schedule', function ($row) {
                    $subject_name = $row->subject_name ?? '';
                    $exam_type = ExamAllType::nameById($row->exam_type);
                    if (!empty($exam_type)) {
                        $subject_name .= " ($exam_type)";
                    }

                    return $subject_name;
                })
                ->rawColumns(['action', 'status'])
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query
                            // ->where('exam_schedules.id', 'like', "%{$search}%")
                            // ->orWhereHas('exam', fn($q) => $q->where('name', 'like', "%{$search}%"))
                            ->whereHas('examScheduleSubjects.subject', fn($q) => $q->where('name', 'like', "%{$search}%"));
                        // ->orWhereHas('examScheduleSubjects.class', fn($q) => $q->where('name', 'like', "%{$search}%"));
                    }
                })
                ->make(true);
        } else {
            $db->with(['examScheduleSubjects']);

            return DataTables::of($db)
                ->addIndexColumn()
                ->addColumn('exam_id', function ($row) {
                    return $row->exam->name ?? '';
                })
                ->addColumn('class_id', function ($row) {
                    // Group by subject_id
                    $grouped = $row->examScheduleSubjects->groupBy('subject_id');

                    $result = $grouped->map(function ($subjects, $subjectId) {
                        // For each subject, get unique class-section
                        $classes = $subjects->map(function ($s) {
                            $className = $s->class->name ?? '';
                            $sectionName = $s->section->name ?? '';

                            return $sectionName ? "$className($sectionName)" : $className;
                        })->unique();

                        // Combine classes for this subject
                        return $classes->implode(', ');
                    });

                    // Join each subject's classes with <br>
                    return $result->implode('<br>');
                })
                ->addColumn('subject_id', function ($row) {
                    if ($row->examScheduleSubjects->isEmpty()) {
                        return '';
                    }
                    $subjects = $row->examScheduleSubjects->unique('subject_id')->map(function ($s) {
                        // $subjects = $row->examScheduleSubjects->unique('subject_id')->map(function ($s) {
                        $subject_name = $s->subject->name ?? '';
                        $exam_type = ExamAllType::nameById($s->exam_type);
                        if (!empty($exam_type)) {
                            $subject_name .= " ($exam_type)";
                        }

                        return $subject_name;
                    });

                    return $subjects->implode('<br>');
                })
                ->addColumn('status', function ($row) {
                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('exam-schedule.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
                })
                ->addColumn('action', function ($row) {
                    $deleteForm = '<button type="button" class="btn btn-sm btn-danger delete-btn" data-ajax_url="' . route('exam-schedule.destroy', $row->id) . '"><i class="fas fa-trash-alt"></i></button>';

                    return $deleteForm;
                })
                ->addColumn('exam_schedule', function ($row) {
                    return Carbon::parse($row->exam_date)->format('Y-M-d')
                        . ' (' . Carbon::parse($row->time_from)->format('h:i A')
                        . ' to ' . Carbon::parse($row->time_to)->format('h:i A') . ')';
                })
                ->rawColumns(['action', 'status', 'class_id', 'subject_id'])
                ->make(true);
        }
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

    public function getExamSchedules($filters = [], $type = '')
    {
        $school = isset($filters['school_id']) ? $filters['school_id'] : session('school_id');
        $session_id = isset($filters['session_id']) ? $filters['session_id'] : session('session_id');

        $query = $this
            ->model
            ->query()
            ->join(
                'exam_schedule_subjects',
                'exam_schedule_subjects.exam_schedule_id',
                '=',
                'exam_schedules.id'
            )
            ->leftJoin(
                'exams',
                'exams.id',
                '=',
                'exam_schedules.exam_id'
            )
            ->leftJoin(
                'subjects',
                'subjects.id',
                '=',
                'exam_schedule_subjects.subject_id'
            );

        $query->where('exam_schedules.school_id', $school);

        $query->where('exam_schedules.session_id', $session_id);

        $query->when($filters['exam_id'] ?? null, function ($q, $examId) {
            $q->where('exam_schedules.exam_id', $examId);
        });

        $query->when($filters['class_id'] ?? null, function ($q, $classId) {
            $q->where('exam_schedule_subjects.class_id', $classId);
        });
        $query->when($filters['section_id'] ?? null, function ($q, $section_id) {
            $q->where('exam_schedule_subjects.section_id', $section_id);
        });

        if ($type == 'by_class') {
            $query->select(
                'exam_schedules.exam_id as id',
                'exams.name'
            );
            $query->groupBy(
                'exam_schedules.exam_id',
                'exams.name'
            );
        }
        // elseif ($type == 'get_subject') {
        //     $query->select(
        //         'exam_schedule_subjects.exam_type',
        //         'exam_schedule_subjects.subject_id',
        //         'subjects.name',
        //         'exam_schedule_subjects.class_id',
        //         'exam_schedule_subjects.section_id'
        //     );
        //     $query->groupBy(
        //         'exam_schedule_subjects.exam_type',
        //         'exam_schedule_subjects.subject_id',
        //         'subjects.name',
        //         'exam_schedule_subjects.class_id',
        //         'exam_schedule_subjects.section_id'
        //     );
        // }
        else {
            $query->select(
                'exam_schedules.id',
                'exam_schedules.exam_id',
                'exams.name',
                'subjects.name as subject_name',
                'exam_schedules.school_id',
                'exam_schedules.session_id',
                'exam_schedules.exam_date',
                'exam_schedules.time_from',
                'exam_schedules.time_to',
                'exam_schedule_subjects.id as exam_schedule_subjects_id',
                'exam_schedule_subjects.subject_id',
                'exam_schedule_subjects.exam_type',
                'exam_schedule_subjects.class_id',
                'exam_schedule_subjects.section_id'
            );
        }

        return $query->get();
    }

    public function delete($id)
    {
        $record = $this->model->find($id);
        if ($record) {
            return $record->delete();
        }

        return false;
    }

    public function store(Request $request)
    {
        // Retrieve input data from the form request
        $school_id = session('school_id');
        $session_id = session('session_id');
        $exam_id = request('exam_id');
        $exam_date = request('exam_date');
        $time_from = request('time_from');
        $time_to = request('time_to');
        $subject_ids = request('subject_id') ?? [];
        $exam_type_ids = request('exam_type') ?? [];
        $class_ids = request('class_id') ?? [];
        Log::info('All Request:', [
            'method' => $request->all(),
        ]);
        // Start the transaction
        DB::beginTransaction();

        try {
            $examSchedule = ExamSchedule::create([
                'exam_id' => $exam_id,
                'exam_date' => $exam_date,
                'time_from' => $time_from,
                'time_to' => $time_to,
                'school_id' => $school_id,
                'session_id' => $session_id,
                'created_by' => authUserId(),
            ]);

            $exam_schedule_id = $examSchedule->id;

            foreach ($subject_ids as $subject_index => $subject_id) {
                foreach ($class_ids[$subject_index] as $class_section) {
                    [$class_id, $section_id] = explode('_', $class_section);
                    $exam_type_id = $exam_type_ids[$subject_index] ?? 0;

                    // Insert the exam schedule record
                    ExamScheduleSubject::create([
                        'exam_schedule_id' => $exam_schedule_id,
                        'exam_type' => $exam_type_id,
                        'subject_id' => $subject_id,
                        'class_id' => $class_id,
                        'section_id' => $section_id,
                        'created_by' => authUserId(),
                    ]);
                }
            }

            DB::commit();

            return ['status' => true, 'message' => 'Exam schedule created successfully.'];
        } catch (\Exception $e) {
            // Rollback the transaction if an error occurs
            DB::rollback();

            // Log the error message (optional)
            \Log::error('Error creating exam schedule: ' . $e->getMessage());

            return ['status' => false, 'msg_1' => $e->getMessage(), 'message' => 'An error occurred while creating the exam schedule. Please try again later.'];
        }
    }

    //teacher api
    public function saveExamSchedule($request)
    {
        // Retrieve input data from the form request
        DB::beginTransaction();

        try {

            // Check if schedule already exists
            $schedule = ExamSchedule::updateOrCreate(
                [
                    'school_id' => $request->school_id,
                    'exam_id' => $request->exam_id,
                    // 'class_id' => $request->class_id,
                    'session_id' => $request->session_id,
                    'exam_date' => Carbon::parse($request->exam_date)->format('Y-m-d'),
                    'time_from' => $request->start_time,
                    'time_to' => $request->end_time,
                    'created_by' => auth()->user()->id,
                    'updated_by' => auth()->user()->id,
                ],
                [
                    'exam_date' => $request->exam_date,
                ]
            );

            // Delete old subjects (for update case)
            ExamScheduleSubject::where('exam_schedule_id', $schedule->id)->delete();

            // Insert new subjects
            foreach ($request->subjects as $subject) {

                ExamScheduleSubject::create([
                    'exam_schedule_id' => $schedule->id,
                    'subject_id' => $subject['subject_id'],
                    'exam_type' => $request->exam_type,
                    'class_id' => $request->class_id,
                    'section_id' => $request->section_id,
                    'created_by' => auth()->user()->id,
                ]);
            }

            DB::commit();

            return ['status' => true, 'message' => 'Exam schedule created successfully.'];

        } catch (\Exception $e) {

            DB::rollBack();

            return ['status' => false, 'msg_1' => $e->getMessage(), 'message' => 'An error occurred while creating the exam schedule. Please try again later.'];
        }
    }

    public function subjectByClass($filters = [])
    {
        // $db = ExamScheduleSubject::query();
        // $db->addSelect('subjects.id as subject_id');
        // $db->addSelect('subjects.name as subject_name');
        // $db->leftJoin('subjects', 'subjects.id', '=', 'exam_schedule_subjects.subject_id');
        // $db->where([['exam_schedule_subjects.class_id',$filters['class_id']],['exam_schedule_subjects.status',1]]);
        // $db->groupBy('exam_schedule_subjects.subject_id');
        // return $db->get();

        $db = ExamScheduleSubject::query();

        $db->select(
            'subjects.id as subject_id',
            'subjects.name as subject_name'
        );

        $db->leftJoin('subjects', 'subjects.id', '=', 'exam_schedule_subjects.subject_id');

        $db->where([
            ['exam_schedule_subjects.class_id', $filters['class_id']],
            ['exam_schedule_subjects.status', 1]
        ]);

        $db->groupBy(
            'subjects.id',
            'subjects.name'
        );

        return $db->get();
    }

    public function examScheduleView(object $request)
    {
        $db = $this->model->query();

        $school = $request->school_id;
        $db->where('exam_schedules.school_id', $school);
        $exam_filter = $request->exam_id;
        $db->when($exam_filter, function ($query) use ($exam_filter) {
            return $query->where('exam_schedules.exam_id', $exam_filter); 
        });

        $classId = $request->class_id;
        $sectionId = $request->section_id;
        
        $db->select('exam_schedule_subjects.subject_id', 'exam_schedule_subjects.exam_type', 'exam_schedules.id', 'exam_schedule_subjects.class_id', 'exam_schedule_subjects.section_id', 'exam_schedules.exam_date', 'exam_schedules.exam_id', 'exam_schedules.school_id', 'subjects.name as subject_name', 'exam_schedules.time_to', 'exam_schedules.time_from');
        
        $db->join('exam_schedule_subjects', 'exam_schedule_subjects.exam_schedule_id', '=', 'exam_schedules.id');
        
        $db->Leftjoin('subjects', 'subjects.id', '=', 'exam_schedule_subjects.subject_id');
        
        if (!empty($classId)) {
            $db->where('exam_schedule_subjects.class_id', $classId);
        }
        if(!empty($sectionId)) {
            $db->where('exam_schedule_subjects.section_id', $sectionId);
        }

        return $db->get()->map(function ($item) {
            $exam_type = DB::table('exam_max_marks')->where(['school_id'=>$item->school_id,'subject_id'=>$item->subject_id,'exam_id'=>$item->exam_id,'class_id'=>$item->class_id,'section_id'=>$item->section_id,'status'=>1])->first();

            $items = [
                'exam_schedule_id' => $item->id,
                'school_id' => $item->school_id,
                'subject_id' => $item->subject_id,
                'max_marks' => $exam_type ? $exam_type->max_marks : 0,
                'exam_date' =>$item->exam_date ? Carbon::parse($item->exam_date)->format('Y-m-d') :'',  // e.g., 22-01-2026
                
                'time_from' =>$item->time_from ? Carbon::parse($item->time_from)->format('h:i A'):'',  // e.g., 09:30 AM
                'time_to' =>$item->time_to ?  Carbon::parse($item->time_to)->format('h:i A') :'',
                'subject_name' => $item->subject_name,
            ];
            return $items;
        });
    }
}
