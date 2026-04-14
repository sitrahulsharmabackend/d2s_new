<?php

namespace App\Repositories\School;

use App\Enums\ExamAllType;
use App\Models\ExamMark;
use App\Models\ExamMaxMark;
use App\Models\StudentEnvelope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;
use DB;

class ExamMaxMarksRepository
{
    protected $model;

    public function __construct(ExamMaxMark $model)
    {
        $this->model = $model;
    }

    public function getExamAllType()
    {
        return ExamAllType::list();
    }

    public function dataTable($request)
    {
        $db = $this->model->query();
        $db->addSelect('exam_max_marks.*');
        $db->addSelect('subjects.name');
        $db->addSelect('exams.name as exam_name');
        $school = getSchoolId();
        $session_id = session('session_id') ?? 0;
        $db->leftJoin('subjects', 'subjects.id', '=', 'exam_max_marks.subject_id');
        $db->leftJoin('exams', 'exams.id', '=', 'exam_max_marks.exam_id');

        $db->where('exam_max_marks.school_id', $school);

        $db->where('exam_max_marks.session_id', $session_id);

        $exam_filter = $request->input('exam_filter');
        $classFilter = $request->input('class_filter', '_');
        [$class_id, $section_id] = explode('_', $classFilter);

        $db->when($exam_filter, function ($query) use ($exam_filter) {
            return $query->where('exam_max_marks.exam_id', $exam_filter);
        });
        $db->when($class_id, function ($query) use ($class_id) {
            return $query->where('exam_max_marks.class_id', $class_id);
        });

        $db->when($section_id, function ($query) use ($section_id) {
            return $query->where('exam_max_marks.section_id', $section_id);
        });

        return DataTables::of($db)
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && $request->search['value'] != '') {
                    $search = $request->search['value'];

                    $query->where(function ($q) use ($search) {
                        $q
                            ->where('subjects.name', 'like', "%{$search}%")
                            ->orWhere('exam_max_marks.max_marks', 'like', "%{$search}%")
                            //   ->orWhere('exams.name', 'like', "%{$search}%")
                            ->orWhere('exam_max_marks.status', 'like', "%{$search}%");
                    });
                }
            })
            ->addIndexColumn()
            ->editColumn('name', function ($row) {
                return $row->name . ' (' . ExamAllType::nameById($row->exam_type) . ')';
            })
            ->addColumn('status', function ($row) {
                $cls = $row->status == 1 ? 'success' : 'danger';
                $status = $row->status == 1 ? 'Active' : 'Inactive';

                return '<a href="javascript:void(0);" id="status-update"
                        data-id="' . $row->id . '"
                        data-action="' . route('exam-max-marks.status') . '">
                        <span class="badge badge-' . $cls . '">' . $status . '</span>
                    </a>';
            })
            ->addColumn('action', function ($row) {
                $editForm = '<button type="button" data-modal-title="Edit Exam Max Marks" data-ajax-url="' . route('exam-max-marks.edit', $row->id) . '" class="btn btn-info btn-sm open-modal" data-id="' . $row->id . '">
    <i class="fas fa-edit"></i>
</button>';
                $deleteForm = '<button type="button" class="btn btn-sm btn-danger delete-btn" data-ajax_url="' . route('exam-max-marks.destroy', $row->id) . '"><i class="fas fa-trash-alt"></i></button>';

                return $editForm . ' ' . $deleteForm;
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
    }

    public function getMarks($filters = [])
    {
        $db = $this->model->query();
        $db->addSelect('exam_max_marks.*');
        $db->addSelect('subjects.name');
        $db->addSelect('exams.name as exam_name');
        $school = getSchoolId();
        $session_id = session('session_id') ?? 0;
        $db->leftJoin('subjects', 'subjects.id', '=', 'exam_max_marks.subject_id');
        $db->leftJoin('exams', 'exams.id', '=', 'exam_max_marks.exam_id');

        $db->where('exam_max_marks.school_id', $school);

        $db->where('exam_max_marks.session_id', $session_id);

        $db->when($filters['exam_id'] ?? null, function ($q, $examId) {
            $q->where('exam_max_marks.exam_id', $examId);
        });

        $db->when($filters['id'] ?? null, function ($q, $id) {
            $q->where('exam_max_marks.id', $id);
        });

        $db->when($filters['class_id'] ?? null, function ($q, $classId) {
            $q->where('exam_max_marks.class_id', $classId);
        });
        $db->when($filters['section_id'] ?? null, function ($q, $section_id) {
            $q->where('exam_max_marks.section_id', $section_id);
        });

        $db->when($filters['subject_id'] ?? null, function ($q, $subject_id) {
            $q->where('exam_max_marks.subject_id', $subject_id);
        });

        $db->when($filters['exam_type'] ?? null, function ($q, $exam_type) {
            $q->where('exam_max_marks.exam_type', $exam_type);
        });

        return $db->get();
    }

    public function getStudentMarks($filters = [], $is_delete = false, $is_api = false)
    {
        $db = ExamMark::query();
        $db->addSelect('exam_marks.*');
        $db->addSelect('subjects.name');
        $db->addSelect('exams.name as exam_name');
        $school = session('school_id') ?? 0;
        $session_id = session('session_id') ?? 0;

        $db->leftJoin('subjects', 'subjects.id', '=', 'exam_marks.subject_id');
        $db->leftJoin('exams', 'exams.id', '=', 'exam_marks.exam_id');
        if ($is_api) {
            $school = $filters['school_id'];
            $session_id = $filters['session_id'];
        }

         $db->where('exam_marks.school_id', $school);

            $db->where('exam_marks.session_id', $session_id);

        $db->when($filters['exam_id'] ?? null, function ($q, $examId) {
            $q->where('exam_marks.exam_id', $examId);
        });

        $db->when($filters['student_id'] ?? null, function ($q, $studentId) {
            $q->where('exam_marks.student_id', $studentId);
        });

        $db->when($filters['id'] ?? null, function ($q, $id) {
            $q->where('exam_marks.id', $id);
        });

        $db->when($filters['class_id'] ?? null, function ($q, $classId) {
            $q->where('exam_marks.class_id', $classId);
        });
        $db->when($filters['section_id'] ?? null, function ($q, $section_id) {
            $q->where('exam_marks.section_id', $section_id);
        });

        $db->when($filters['subject_id'] ?? null, function ($q, $subject_id) {
            $q->where('exam_marks.subject_id', $subject_id);
        });

        $db->when($filters['exam_type'] ?? null, function ($q, $exam_type) {
            $q->where('exam_marks.exam_type', $exam_type);
        });

        if ($is_delete) {
            return $db;
        }
        if ($is_api) {
            $db->withMaxMarks();
        }
        return $db->get();
    }

    public function examByClass($filters = [])
    {
        $school = $filters['school_id'];
        $classId = $filters['class_id'];
        
        $db = $this->model->query();
        $db->addSelect('exams.id as exam_id');
        $db->addSelect('exams.name as exam_name');
        $db->addSelect('exam_max_marks.max_marks');

        $db->leftJoin('exams', 'exams.id', '=', 'exam_max_marks.exam_id');

        $db->where([['exam_max_marks.school_id', $school],['exam_max_marks.status',1]]);
        $db->when($classId ?? null, function ($q, $classId) {
            $q->where('exam_max_marks.class_id', $classId);
        });

        return $db->get();
    }

    function getStudents($class_id, $section_id)
    {
        $q = StudentEnvelope::join(
            'students',
            'student_envelopes.student_id',
            'students.id'
        )
            ->select(
                'student_envelopes.id',
                'student_envelopes.student_id',
                'students.name',
                'student_envelopes.roll_no',
                'students.photo',
                'students.father_name',
                'students.mother_name',
                'students.sr_no_auto_start',
                'student_envelopes.class_id',
                'student_envelopes.school_id',
                'student_envelopes.section_id',
                'student_envelopes.session_id as admission_year'
            )
            ->where('students.registration_type', 'Admission');

        $sessionId = session('session_id');
        $schoolId = session('school_id');
        $q->where('student_envelopes.school_id', $schoolId);
        $q->where('student_envelopes.session_id', $sessionId);
        $q->where('student_envelopes.class_id', $class_id);
        $q->where('student_envelopes.section_id', $section_id);
        $q->orderBy('student_envelopes.roll_no');
        return $q->get();
    }

    public function resultSummary($results)
    {
        $totalMarks = $results->sum(fn($r) => (int) $r->marks);
        $totalMax = $results->sum(fn($r) => (int) $r->max_marks);

        $percentage = $totalMax > 0
            ? round(($totalMarks / $totalMax) * 100)
            : 0;

        return [
            'total' => "{$totalMarks}/{$totalMax}",
            'percentage' => $percentage . '%',
            'score' => $this->grade($percentage),
        ];
    }

    private function grade($percentage)
    {
        if ($percentage >= 75)
            return 'Excellent';
        if ($percentage >= 60)
            return 'Good';
        if ($percentage >= 40)
            return 'Average';
        return 'Needs Improvement';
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

        $max_marks = request('max_marks');
        $exam_id = request('exam_id');
        [$class_id, $section_id] = explode('_', $request->input('class_id'));
        Log::info('All Request:', [
            'method' => $request->all(),
        ]);
        DB::beginTransaction();

        try {
            ExamMaxMark::where(['exam_id' => $exam_id,
                'class_id' => $class_id,
                'section_id' => $section_id,
                'school_id' => $school_id,
                'session_id' => $session_id])->delete();

            foreach ($max_marks as $subject_id => $subjects) {
                foreach ($subjects as $type => $marks) {
                    ExamMaxMark::Create(
                        [
                            'exam_id' => $exam_id,
                            'class_id' => $class_id,
                            'section_id' => $section_id,
                            'school_id' => $school_id,
                            'session_id' => $session_id,
                            'created_by' => authUserId(),
                            'subject_id' => $subject_id,
                            'max_marks' => $marks,
                            'exam_type' => $type,
                        ]
                    );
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

    public function storeMax(Request $request)
    {
        $school_id = session('school_id');
        $session_id = session('session_id');

        $max_marks = request('max_marks');
        $exam_id = request('exam_id');
        [$class_id, $section_id] = explode('_', $request->input('class_id', '_'));
        [$subject_id, $exam_type] = explode('_', $request->input('subject_id', '_'));

        $students = $request->input('students');  // [student_id => marks]
        $types = $request->input('student_type');

        DB::beginTransaction();

        try {
            
            $assignedRaw = $this->getStudentMarks($filter, true)->delete();

            foreach ($students as $studentId => $marks) {
                $type = $types[$studentId] ?? 1;  // default None = 1

                \App\Models\ExamMark::Create(
                    [
                        'student_id' => $studentId,
                        'exam_id' => $exam_id,
                        'class_id' => $class_id,
                        'section_id' => $section_id,
                        'subject_id' => $subject_id,
                        'school_id' => $school_id,
                        'session_id' => $session_id,
                        'created_by' => authUserId(),
                        'marks' => $type == 1 ? $marks : 0,
                        'type' => $type,
                        'exam_type' => $exam_type,
                    ]
                );
            }

            DB::commit();

            return ['status' => true, 'message' => 'Exam marks assigned successfully.'];
        } catch (\Exception $e) {
            // Rollback the transaction if an error occurs
            DB::rollback();

            // Log the error message (optional)
            \Log::error('Error creating exam schedule: ' . $e->getMessage());

            return ['status' => false, 'msg_1' => $e->getMessage(), 'message' => 'An error occurred while assigning the exam marks. Please try again later.'];
        }

    }

    public function saveExamMark($request)
    {
        DB::beginTransaction();

        try {
            
            // $assignedRaw = $this->getStudentMarks($filter, true)->delete();

            foreach ($request->students as  $student) {
            
                \App\Models\ExamMark::Create(
                    [
                        'student_id' => $student->student_id,
                        'exam_id' => $request->exam_id,
                        'class_id' => $request->class_id,
                        'section_id' => $request->section_id,
                        'subject_id' => $request->subject_id,
                        'school_id' => $request->school_id,
                        'session_id' => $request->session_id,
                        'created_by' => auth('sanctum')->user()->id,
                        'marks' => $request->marks
                        // 'type' => 1,
                        // 'exam_type' => $exam_type,
                    ]
                );
            }

            DB::commit();

            return ['status' => true, 'message' => 'Exam marks assigned successfully.'];
        } catch (\Exception $e) {
            // Rollback the transaction if an error occurs
            DB::rollback();

            // Log the error message (optional)
            \Log::error('Error creating exam schedule: ' . $e->getMessage());

            return ['status' => false, 'msg_1' => $e->getMessage(), 'message' => 'An error occurred while assigning the exam marks. Please try again later.'];
        }
    }

    public function storeUpdateMax(Request $request)
    {
        $school_id = session('school_id');
        $session_id = session('session_id');

        $max_marks = request('max_marks');
        $exam_id = request('exam_id');
        [$class_id, $section_id] = explode('_', $request->input('class_id', '_'));
        [$subject_id, $exam_type] = explode('_', $request->input('subject_id', '_'));

        $students = $request->input('students');  // [student_id => marks]
        $types = $request->input('student_type');

        $filter = ['exam_type' => $exam_type, 'class_id' => $class_id, 'section_id' => $section_id, 'subject_id' => $subject_id, 'exam_id' => $exam_id];

        DB::beginTransaction();

        try {
            foreach ($students as $studentId => $marks) {
                $type = 1;  // default None = 1

                \App\Models\ExamMark::Create(
                    [
                        'student_id' => $studentId,
                        'exam_id' => $exam_id,
                        'class_id' => $class_id,
                        'section_id' => $section_id,
                        'subject_id' => $subject_id,
                        'school_id' => $school_id,
                        'session_id' => $session_id,
                        'created_by' => authUserId(),
                        'marks' => $type == 1 ? $marks : 0,
                        'type' => $type,
                        'exam_type' => $exam_type,
                    ]
                );
            }

            DB::commit();

            return ['status' => true, 'message' => 'Exam marks assigned successfully.'];
        } catch (\Exception $e) {
            // Rollback the transaction if an error occurs
            DB::rollback();

            // Log the error message (optional)
            \Log::error('Error creating exam schedule: ' . $e->getMessage());

            return ['status' => false, 'msg_1' => $e->getMessage(), 'message' => 'An error occurred while assigning the exam marks. Please try again later.'];
        }
    }

    public function update(Request $request, $id)
    {
        // Retrieve input data from the form request
        $marksValue = $request->input('max_marks')[$id];

        DB::beginTransaction();

        try {
            // Update record
            $examMaxMark = ExamMaxMark::findOrFail($id);
            $examMaxMark->max_marks = $marksValue;
            $examMaxMark->save();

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

    public function ExamStudentsMark($filters = [], $is_api = false)
    {
        $db = ExamMark::query();
        $db->addSelect('students.id as student_id');
        $db->addSelect('students.roll_no');
        $db->addSelect('students.name');
        $db->addSelect('students.father_name');
        $db->addSelect('subjects.name as subject_name');
        $db->addSelect('exams.name as exam_name');
        $db->addSelect('exam_marks.marks');

        $db->leftJoin('subjects', 'subjects.id', '=', 'exam_marks.subject_id');
        $db->leftJoin('students', 'students.id', '=', 'exam_marks.student_id');
        $db->leftJoin('exams', 'exams.id', '=', 'exam_marks.exam_id');
        $school = $filters['school_id'];

        $db->where('exam_marks.school_id', $school);

        $db->when($filters['exam_id'] ?? null, function ($q, $examId) {
            $q->where('exam_marks.exam_id', $examId);
        });

        $db->when($filters['student_id'] ?? null, function ($q, $studentId) {
            $q->where('exam_marks.student_id', $studentId);
        });

        $db->when($filters['id'] ?? null, function ($q, $id) {
            $q->where('exam_marks.id', $id);
        });

        $db->when($filters['class_id'] ?? null, function ($q, $classId) {
            $q->where('exam_marks.class_id', $classId);
        });
        $db->when($filters['section_id'] ?? null, function ($q, $section_id) {
            $q->where('exam_marks.section_id', $section_id);
        });

        $db->when($filters['subject_id'] ?? null, function ($q, $subject_id) {
            $q->where('exam_marks.subject_id', $subject_id);
        });

        $db->when($filters['exam_type'] ?? null, function ($q, $exam_type) {
            $q->where('exam_marks.exam_type', $exam_type);
        });

        return $db->get();
    }



}
