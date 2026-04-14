<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\StudentRequest;
use App\Imports\StudentsImport;
use App\Models\Student;
use App\Repositories\Backend\{ClassRepository, SessionRepository, SectionRepository, SchoolRepository};
use App\Repositories\School\StudentRepository;
use App\Services\CommonService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;

class StudentController extends Controller
{
    protected $ClassRepository;
    protected $StudentRepository;
    protected $SessionRepository;
    protected $SectionRepository;
    protected $SchoolRepository;
    public $data = [];

    public function __construct(StudentRepository $StudentRepository, ClassRepository $ClassRepository, SessionRepository $SessionRepository, SectionRepository $SectionRepository, SchoolRepository $SchoolRepository)
    {
        $this->ClassRepository = $ClassRepository;
        $this->SchoolRepository = $SchoolRepository;
        $this->StudentRepository = $StudentRepository;
        $this->SessionRepository = $SessionRepository;
        $this->SectionRepository = $SectionRepository;
        $this->data['title'] = 'Student';
        $this->data['headerelements'] = array(
            'js_element' => [
                'class_section_data' => [],
            ],
            'css' => array(
                'vendor/dropify/css/dropify.min.css',
            ),
            'js' => array(
                // 'js/validations.js',
                'js/student.js',
                'vendor/dropify/js/dropify.min.js',
            ),
        );

        $this->data['page_setting']['name'] = 'Student';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Student', 'url' => route('student.index')];
        $this->data['Class'] = [];
        $this->data['Session'] = [];
        $this->data['fees_flag'] = false;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->StudentRepository->dataTable($request);
            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('status', function ($class) {
                    $cls = $class->status == 1 ? 'success' : 'danger';
                    $status = $class->status == 1 ? 'Active' : 'Inactive';
                    return '<a href="javascript:void(0);" id="status-update" data-id="' . $class->id . '" data-action="' . route('student.status') . '"><span class="badge badge-' . $cls . '">' . $status . '</span></a>';
                })
                ->editColumn('name', function ($student) {
                    return "$student->name";
                })
                ->editColumn('dob_format', function ($student) {
                    return date('d-m-Y',strtotime($student->dob));
                })
                ->editColumn('doa', function ($student) {
                    return date('d-m-Y',strtotime($student->doa));
                })
                ->addColumn('class_section', function ($student) {

                    $class = $student->assignClasses?->classes?->name ?? '';
                    $section = $student->section?->name ?? $student->section?->section?->name ?? '';

                    return $class . ' (' . $section . ')';
                })
                ->addColumn('dob', function ($student) {
                    $formattedDob = Carbon::parse($student->dob)->format('dmY');

                    return $formattedDob;
                })
                ->addColumn('action', function ($class) {
                   $wet = "onclick=\"return confirm('Are you sure you want to delete this?');\"";

                    $editForm = '<button type="button" class="btn btn-info btn-sm open-student-modal" data-id="' . $class->id . '"><i class="fas fa-edit"></i></button>';
                    $deleteForm = '<form action="' . route('student.destroy', $class->id) . '" method="POST" style="display:inline;">' . csrf_field() . method_field('DELETE') . '<button type="submit" class="btn btn-sm btn-danger" '.$wet.'><i class="fas fa-trash-alt"></i></button></form>';
                    return $editForm . ' ' . $deleteForm;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        // $this->data['Class'] = getSchoolByClassSection(session('school_id'));

        $allowed = getAllowedClasses('school', 'student');

        $classes = getSchoolByClassSection(session('school_id'));

        if (!$allowed['is_all'] && !empty($allowed['raw'])) {

            $classes = array_filter($classes, function ($c) use ($allowed) {
                return in_array($c['class_section_id'], $allowed['raw']);
            });

            $classes = array_values($classes);
        }

        // print_r($classes);die;
        $this->data['Class'] = $classes; 
        $this->data['headerelements']['js_element']['class_section_data'] = $this->data['Class'];

        $this->data['School_id'] = session('school_id');
        $this->data['Session'] = $this->SessionRepository->allActive();
        $this->data['Sr_no'] = $this->StudentRepository->generateSrNo();
        $this->data['enquiry_no'] = $this->StudentRepository->generateEnquiryNo();
        return view('school.students.index', $this->data);
    }

    public function create()
    {
        // $this->data['Class'] = getSchoolByClassSection(session('school_id'));

        $allowed = getAllowedClasses('school', 'student');

        $classes = getSchoolByClassSection(session('school_id'));

        if (!$allowed['is_all'] && !empty($allowed['raw'])) {

            $classes = array_filter($classes, function ($c) use ($allowed) {
                return in_array($c['class_section_id'], $allowed['raw']);
            });
        }

        $this->data['Class'] = $classes;

        $this->data['School_id'] = session('school_id');
        $this->data['Session'] = $this->SessionRepository->allActive();
        $this->data['Sr_no'] = $this->StudentRepository->generateSrNo();
        $this->data['enquiry_no'] = $this->StudentRepository->generateEnquiryNo();
        return view('school.students.form', $this->data);
    }

    public function uploadStudent()
    {
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['School_id'] = session('school_id');
        return view('school.students.upload', $this->data);
    }

    // Store a newly created
    public function store(StudentRequest $request)
    {
        $db = $this->StudentRepository->create($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Student added successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show details of a single school

    public function show(Student $student)
    {
        return view('school.students.index', compact('student'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->StudentRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Student status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit school';
        $this->data['student'] = $this->StudentRepository->find($id);
        // $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $allowed = getAllowedClasses('school', 'student');

        $classes = getSchoolByClassSection(session('school_id'));

        if (!$allowed['is_all'] && !empty($allowed['raw'])) {

            $classes = array_filter($classes, function ($c) use ($allowed) {
                return in_array($c['class_section_id'], $allowed['raw']);
            });
        }

        $this->data['Class'] = $classes;
        $this->data['School_id'] = session('school_id');
        // print_r($this->data['student']);die;
        $this->data['Session'] = $this->SessionRepository->allActive();
        return view('school.students.form', $this->data);
    }

    // Update an existing school
    public function update(StudentRequest $request, $id)
    {
        $db = $this->StudentRepository->update($id, $request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Student updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->StudentRepository->delete($id)) {
            return redirect()->route('student.index')->with('success', 'student deleted successfully!');
        }
    }

    public function importOld(Request $request, CommonService $commonService, StudentRepository $studentRepository)
    {
        $request->validate([
            'file' => 'required|max:2048',  // Restrict to Excel files only
            'class' => 'required|regex:/^\d+_\d+$/',
            'school_id' => 'required',
        ]);

        try {
            $classParts = explode('_', $request->class);
            $classId = $classParts[0];
            $sectionId = $classParts[1];
            $schoolId = $request->school_id ?? session('school_id');

            // Read Excel file into an array
            $excelData = Excel::toArray([], $request->file('file'))[0];  // [0] gets the first sheet
            $headers = array_shift($excelData);  // Remove and store headers
            $excelContent = [];

            foreach ($excelData as $index => $row) {
                if (!empty(array_filter($row))) {  // Skip empty rows
                    $excelContent[$index] = array_combine($headers, $row);
                }
            }

            // Print Excel data to log
            \Log::info('Excel Data:', ['headers' => $headers, 'rows' => $excelContent]);
            // return response()->json([
            //     'success' => false,
            //     'message' => 'Some rows failed to import: ' . json_encode(['headers' => $headers, 'rows' => $excelContent]),
            //     'excel_data' => $excelContent // Return Excel data on failure
            // ], 422);
            // Proceed with import
            $import = new StudentsImport($classId, $sectionId, $schoolId, $commonService, $studentRepository);
            Excel::import($import, $request->file('file'));
            $successCount = $import->getSuccessCount();
            $failures = $import->getFailures();
            $success = $successCount > 0 ? "$successCount Students imported successfully." : 'No students were imported.';
            if (!empty($failures)) {
                $groupedErrors = [];

                foreach ($failures as $failure) {
                    $row = $failure->row();  // Excel row number including heading
                    if (!isset($groupedErrors[$row])) {
                        $groupedErrors[$row] = [
                            'row' => $row,
                            'errors' => [],
                            'values' => $failure->values()
                        ];
                    }

                    // Add multiple errors per attribute if needed
                    if (!isset($groupedErrors[$row]['errors'][$failure->attribute()])) {
                        $groupedErrors[$row]['errors'][$failure->attribute()] = [];
                    }

                    $groupedErrors[$row]['errors'][$failure->attribute()] = array_merge(
                        $groupedErrors[$row]['errors'][$failure->attribute()],
                        $failure->errors()
                    );
                }

                return response()->json([
                    'status' => false,
                    'success' => $success,
                    'count' => $successCount,
                    'message' => 'Some rows failed to import',
                    'errors' => array_values($groupedErrors)
                ], 422);
            }

            return response()->json([
                'status' => true,
                'message' => $success,
                'count' => $successCount,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error importing students: ' . $e->getMessage(), 'excel_data' => null], 500);
        }
    }

    public function import(Request $request, CommonService $commonService, StudentRepository $studentRepository)
    {
        $request->validate([
            'file' => 'required|max:2048',
            // 'class' => 'nullable|regex:/^\d+_\d+$/',
            'school_id' => 'required',
        ]);

        try {
            $classParts = explode('_', $request->class);
            $classId = $classParts[0] ?? 0;
            $sectionId = $classParts[1] ?? 0;
            // $schoolId = $request->school_id ?? session('school_id');
            $schoolId = session('school_id') ?? $request->school_id;
            $admission_year = session('session_id') ?? 1;
            // Initialize the import
            $import = new StudentsImport($admission_year, $classId, $sectionId, $schoolId, $commonService, $studentRepository);
            Excel::import($import, $request->file('file'));

            // Check for validation failures
            $failures = $import->getFailures();
            if (!empty($failures)) {
                $groupedErrors = [];

                foreach ($failures as $failure) {
                    $row = $failure->row();
                    if (!isset($groupedErrors[$row])) {
                        $groupedErrors[$row] = [
                            'row' => $row,
                            'errors' => [],
                            'values' => $failure->values()
                        ];
                    }

                    if (!isset($groupedErrors[$row]['errors'][$failure->attribute()])) {
                        $groupedErrors[$row]['errors'][$failure->attribute()] = [];
                    }

                    $groupedErrors[$row]['errors'][$failure->attribute()] = array_merge(
                        $groupedErrors[$row]['errors'][$failure->attribute()],
                        $failure->errors()
                    );
                }

                return response()->json([
                    'status' => false,
                    'message' => 'Some rows failed validation',
                    'errors' => array_values($groupedErrors)
                ], 422);
            }

            // If no failures, save the valid rows
            $import->saveValidRows();
            $successCount = $import->getSuccessCount();
            $success = $successCount > 0 ? "$successCount Students imported successfully." : 'No students were imported.';

            return response()->json([
                'status' => true,
                'message' => $success,
                'count' => $successCount,
                'studentData' => $import->getImportedStudents()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error importing students: ' . $e->getMessage(),
                'excel_data' => null
            ], 500);
        }
    }

    public function filters(Request $request)
    {
        $db = $this->StudentRepository->filters($request);
        return response()->json($db);
    }
}
