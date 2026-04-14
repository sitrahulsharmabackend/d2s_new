<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\StudentRequest;
use App\Imports\StudentsImport;
use App\Repositories\Backend\{ClassRepository, SessionRepository, SectionRepository, SchoolRepository};
use App\Repositories\School\StudentRepository;
use App\Services\CommonService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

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
            'css' => array(
                'vendor/dropify/css/dropify.min.css',
            ),
            'js' => array(
                'js/validations.js',
                'vendor/dropify/js/dropify.min.js',
            ),
        );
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
            $student = $this->StudentRepository->dataTable($request);
            $totalRecords = $this->StudentRepository->allcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $student->get()->map(function ($student, $i) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if ($student->status == 1) {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $i + 1,
                        'sr_no_auto_start' => $student->sr_no_auto_start,
                        'name' => "$student->name ( $student->father_name )",
                        'user_name' => $student->user_name,
                        'password' => $student->dob,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="' . $student->id . '" data-action="' . route('student.status') . '"><span class="badge badge-' . $cls . '">' . $status . '</span></a>',
                        // 'created_at' => Carbon::parse($student->created)->format('d-M-Y h:i A'),
                        'action' => '<a href="' . route('student.edit', $student->id) . '#create" class="btn btn-default btn-circle icon">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="' . route('student.destroy', $student->id) . '" method="POST" style="display:inline;">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);
        }
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['School_id'] = session('school_id');
        $this->data['Session'] = $this->SessionRepository->allActive();
        $this->data['Sr_no'] = $this->StudentRepository->generateSrNo();
        $this->data['enquiry_no'] = $this->StudentRepository->generateEnquiryNo();
        return view('school.students.index', $this->data);
    }

    // Store a newly created
    public function store(StudentRequest $request)
    {
        $db = $this->StudentRepository->create($request);
        if ($db) {
            return redirect()->route('student.index')->with('success', 'Student added successfully!');
        } else {
            return redirect()->route('student.index')->with('error', 'Something went wrong!');
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('school.students.show', compact('school'));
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
        $this->data['Class'] = getSchoolByClassSection(session('school_id'));
        $this->data['School_id'] = session('school_id');

        $this->data['Session'] = $this->SessionRepository->allActive();
        return view('school.students.index', $this->data);
    }

    // Update an existing school
    public function update(StudentRequest $request, $id)
    {
        // dd($request->file('document'));

        // if ($request->hasFile('photo')) {
        //     $file = $request->file('photo');
        //     // You can get file name, size, mime type etc.
        //     $filename = $file->getClientOriginalName();
        //     $size = $file->getSize();
        //     dd($filename, $size);die;
        // }
        // print_r($request->all());die;
        $db = $this->StudentRepository->update($id, $request);
        if ($db) {
            return redirect()->route('student.index')->with('success', 'student updated successfully!');
        } else {
            return redirect()->route('student.index')->with('error', 'Something went wrong!');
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
            'class' => 'required|regex:/^\d+_\d+$/',
            'school_id' => 'required',
        ]);

        try {
            $classParts = explode('_', $request->class);
            $classId = $classParts[0];
            $sectionId = $classParts[1];
            $schoolId = $request->school_id ?? session('school_id');
            $admission_year = 1;
            // Initialize the import
            $import = new StudentsImport($admission_year,$classId, $sectionId, $schoolId, $commonService, $studentRepository);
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
