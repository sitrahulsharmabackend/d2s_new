<?php

namespace App\Http\Controllers\School;

use App\Exports\ExamMarksheetExport;
use App\Http\Controllers\Controller;
use App\Imports\ExamMarksheetImport;
use App\Models\{Subject, School};
use App\Models\Student;
use App\Repositories\Backend\ExamRepository;
use App\Repositories\Backend\SubjectRepository;
use App\Repositories\School\ExamMaxMarksRepository;
use App\Repositories\School\ExamScheduleRepository;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class ExamMaxMarkController extends Controller
{
    protected $ExamScheduleRepository;

    protected $ExamMaxMarksRepository;

    protected $SubjectRepository;

    protected $ExamRepository;

    public $data = [];

    public function __construct(ExamScheduleRepository $ExamScheduleRepository, ExamMaxMarksRepository $ExamMaxMarksRepository, SubjectRepository $SubjectRepository, ExamRepository $ExamRepository)
    {
        $this->ExamScheduleRepository = $ExamScheduleRepository;
        $this->ExamMaxMarksRepository = $ExamMaxMarksRepository;
        $this->SubjectRepository = $SubjectRepository;
        $this->ExamRepository = $ExamRepository;
        $this->data['title'] = 'Exam Max Marks';
        $this->data['headerelements'] = [];
        $this->data['headerelements'] = ['css' => [
            'css/select2.min.css',
        ], 'js' => ['js/select2.min.js', 'js/exam-max-marks.js', 'js/common-filter.js']];

        $this->data['page_setting']['name'] = 'Exam Max Marks';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Exam Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Exam Max Marks', 'url' => route('exam-max-marks.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->ExamMaxMarksRepository->dataTable($request);
        }

        $school = getSchoolId();

        $this->data['assign_class'] = getSchoolByClassSection($school);
        $this->data['assign_exam'] = $this->ExamRepository->findSchoolBy($school);

        return view('school.exam-max-marks.index', $this->data);
    }

    public function exportExcel(Request $request)
    {
        try {
            $request->validate([
                'class_id' => 'required',
                'exam_id' => 'required',
                // 'section_id' => 'required',
            ], [
                'exam_id.required' => 'Please select Exam',
                'class_id.required' => 'Please select Class',
                // 'section_id.required' => 'Please select Section',
            ]);
            $class_id = $request->class_id;
            $section_id = $request->section_id;
            $exam_id = $request->exam_id;

            $exam = $this->ExamRepository->find($exam_id);

            $school = School::find(session('school_id'));
            $schoolName = $school->name ?? '';

            $filter = ['class_id' => $class_id, 'section_id' => $section_id, 'exam_id' => $exam_id];

            $className = getSchoolByClassSectionName($class_id, $section_id);
            $examName = $exam->name ?? '';

            $students = $this->ExamMaxMarksRepository->getStudents($class_id, $section_id);
            $subjects = $this->ExamScheduleRepository->getExamSchedules($filter, 'get_subject');

            $assignMaxMarks = $this->ExamMaxMarksRepository->getMarks($filter)->keyBy(function ($item) {
                return $item->subject_id . '_' . $item->exam_type;
            });

            $subjects = $subjects->filter(function ($subject) use ($assignMaxMarks) {
                $key = $subject->subject_id . '_' . $subject->exam_type;
                return isset($assignMaxMarks[$key]) && $assignMaxMarks[$key]->max_marks;
            })->map(function ($subject) use ($assignMaxMarks) {
                // Add max_marks from assignMaxMarks
                $key = $subject->subject_id . '_' . $subject->exam_type;
                $subject->max_marks = $assignMaxMarks[$key]->max_marks ?? 0;

                // Get exam type name
                $exam_type_name = \App\Enums\ExamAllType::nameById($subject->exam_type);

                // Display name for Excel heading: Subject (Max Marks) [Exam Type]
                $subject->display_name = $subject->subject_name . ' [' . $subject->max_marks . '] [' . $exam_type_name . ']';

                return $subject;
            })->values();  // reset keys

            $assignedStudentMarks = $this->ExamMaxMarksRepository->getStudentMarks($filter)->keyBy(function ($item) {
                return $item->subject_id . '_' . $item->exam_type . '_' . $item->student_id;
            });
            // dd($assignedStudentMarks);

            $timestamp = now()->format('Ymd_His');  // e.g., 20260119_153045

            $fileName = "marksheet_{$timestamp}.xlsx";
            return Excel::download(
                new ExamMarksheetExport($students, $subjects, $assignedStudentMarks, $assignMaxMarks, $schoolName, $className, $examName),
                $fileName
            );
        } catch (ValidationException $e) {
            // Laravel validation errors
            $errors = collect($e->errors())->flatten()->toArray();
            $firstError = $errors[0] ?? 'Validation failed';
            return response()->json([
                'status' => false,
                'message' => $firstError,
            ], 422);
        } catch (\Throwable $e) {
            // Excel / logical import errors
            return response()->json([
                'status' => false,
                'message' => 'Import failed',
                'errors' => explode("\n", $e->getMessage())
            ], 422);
        }
    }

    public function importExcel(Request $request)
    {
        try {
            $request->validate([
                'exam_id' => 'required|integer',
                'class_id' => 'required|integer',
                'section_id' => 'required|integer',
                'file' => 'required|mimes:xlsx,xls',
            ], [
                'file.required' => 'Please select Excel file',
                'exam_id.required' => 'Please select Exam',
                'class_id.required' => 'Please select Class',
                'section_id.required' => 'Please select Section',
            ]);

            $schoolId = session('school_id');
            $sessionId = session('session_id');

            Excel::import(new ExamMarksheetImport(
                $request->exam_id,
                $request->class_id,
                $request->section_id,
                $schoolId,
                $sessionId
            ), $request->file('file'));

            return response()->json([
                'status' => true,
                'message' => 'Marks imported successfully.'
            ]);
        } catch (ValidationException $e) {
            // Laravel validation errors
            $errors = collect($e->errors())->flatten()->toArray();

            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $errors
            ], 422);
        } catch (\Throwable $e) {
            // Excel / logical import errors
            return response()->json([
                'status' => false,
                'message' => 'Import failed',
                'errors' => explode("\n", $e->getMessage())
            ], 422);
        }
    }

    // Store a newly created city
    public function create()
    {
        $school = getSchoolId();
        $this->data['assign_class'] = getSchoolByClassSection($school);

        return view('school.exam-max-marks.form', $this->data);
    }

    public function edit(Request $request, $id)
    {
        $school = getSchoolId();

        $this->data['assign_class'] = getSchoolByClassSection($school);
        $this->data['id'] = $id;
        $this->data['row'] = $this->ExamMaxMarksRepository->getMarks(['id' => $id])->first();

        return view('school.exam-max-marks.form', $this->data);
    }

    public function update(Request $request, $id)
    {
        $db = $this->ExamMaxMarksRepository->update($request, $id);

        return response()->json($db);
    }

    // Store a newly created city
    public function store(Request $request)
    {
        $db = $this->ExamMaxMarksRepository->store($request);

        return response()->json($db);
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->ExamMaxMarksRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Exam max marks status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->ExamMaxMarksRepository->delete($id)) {
            return response()->json(['status' => true, 'msg' => 'Exam schedule deleted successfully!']);
        }

        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    public function getExamsByClass(Request $request)
    {
        $filter = ['class_id' => $request->query('class_id'), 'section_id' => $request->query('section_id')];
        $data = $this->ExamScheduleRepository->getExamSchedules($filter, 'by_class');

        return response()->json(['status' => true, 'data' => $data]);
    }

    public function getExamsBySubject(Request $request)
    {
        $id = $request->query('id');
        $filter = ['class_id' => $request->query('class_id'), 'exam_id' => $request->query('exam_id'), 'section_id' => $request->query('section_id'), 'id' => $id];
        $subjects = $this->ExamScheduleRepository->getExamSchedules($filter, 'get_subject');

        $is_subject = $request->query('is_subject') ?? false;

        $getMarks = $this->ExamMaxMarksRepository->getMarks($filter);
        if ($id) {
            $getMarks = collect([$getMarks->first()]);
        }
        $marksBySubject = $getMarks->keyBy(function ($item) {
            return $item->subject_id . '_' . $item->exam_type;
        });

        if ($is_subject) {
            $html = view('school.exam-marks.form-table', compact('subjects', 'marksBySubject', 'id'))->render();
        } else {
            $html = view('school.exam-max-marks.form-table', compact('subjects', 'marksBySubject', 'id'))->render();
        }

        return response()->json(['status' => true, 'is_show' => count($subjects) > 0, 'data' => $html, 'getMarks' => $getMarks]);
    }
}
