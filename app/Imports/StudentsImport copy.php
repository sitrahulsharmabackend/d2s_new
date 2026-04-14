<?php
namespace App\Imports;

use App\Models\Student;
use App\Repositories\School\StudentRepository;
use App\Services\CommonService;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Auth;
use Config;
use DateTime;
use Illuminate\Validation\Rule;

class StudentsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    protected $successCount = 0;
    protected $failures;
    protected $importedStudents = [];
    protected $classId;
    protected $sectionId;
    protected $schoolId;
    protected $CommonService;
    protected $StudentRepository;

    public function __construct($classId, $sectionId, $schoolId, CommonService $CommonService, StudentRepository $StudentRepository)
    {
        $this->classId = $classId;
        $this->sectionId = $sectionId;
        $this->schoolId = $schoolId;
        $this->CommonService = $CommonService;
        $this->StudentRepository = $StudentRepository;
    }

    public function model(array $row)
    {
        // Log to confirm method is reached
        Log::info('Entered model method', ['row_data' => $row]);

        $socialCategoryConfig = Config::get('master.social_category');
        $genderConfig = Config::get('master.gender');
        $bloodGroupConfig = Config::get('master.blood_group');
        $gender = $genderConfig[strtoupper($row['gender'] ?? null)] ?? null;
        $socialCategory = $socialCategoryConfig[strtoupper($row['social_category'] ?? null)] ?? null;

        $student = new Student();
        $student->name = trim($row['first_name'] ?? '');
        // $student->name = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
        $student->registration_type = 'Admission';
        $student->father_name = $row['father_name'] ?? null;
        $student->mother_name = $row['mother_name'] ?? null;
        $student->email = $row['email'] ?? null;
        $student->contact_no = $row['contact'] ?? null;
        $student->alternate_contact_no = $row['other_contact'] ?? null;
        $student->roll_no = $row['roll_no'] ?? null;
        $student->dob = $this->parseDate($row['dob'] ?? null);
        $student->address = $row['address'] ?? null;
        $student->gender = $gender ? strtoupper($gender) : null;
        $student->doa = $this->parseDate($row['doa'] ?? null);
        $student->social_category = $socialCategory ? strtoupper($socialCategory) : null;
        $student->aadhar_no = $row['aadhar_no'] ?? null;
        $student->previous_school = $row['last_school'] ?? null;
        $student->appar_id = $row['apaar_id'] ?? null;
        $student->blood_group = $bloodGroupConfig[strtoupper($row['blood_group'] ?? null)] ?? null;
        $student->pan_no = $row['pen_no'] ?? null;
        $student->school_id = $this->schoolId ?? 0;
        $student->class_id = $this->classId;
        $student->section_id = $this->sectionId;
        $student->created_by = Auth::user()->id ?? 1;
        $student->rte_non_rte = 'NON-RTE';
        $student->rural_urban = 'RURAL';

        $student->sr_no_auto_start = $this->StudentRepository->generateSrNo();
        $student->enquiry_no = $this->StudentRepository->generateEnquiryNo();
        if (!empty(@$row['photo'])) {
            $student->photo = uploadUrlFile($row['photo']);
        }
        if ($student->save()) {
            // $userName = $this->CommonService->createSlug('STU-' . $student->name, 'students', 'user_name', $student->id);
            // $student->user_name = $userName;
            $this->successCount++;
            $student->generateUsername()->save();
            $student->generatePassword()->save();
            // $student->save();
            $this->importedStudents[] = $student->toArray();
        } else {
            Log::error('Failed to save student:', $student->getAttributes());
        }

        return $student;  // Required by ToModel
    }

    public function getImportedStudents()
    {
        return $this->importedStudents;
    }

    public function rules(): array
    {
        $classOnly = $this->classId;
        $sectionOnly = $this->sectionId;
        $school_id = $this->schoolId;
        $socialCategoryKeys = array_keys(Config::get('master.social_category'));
        $genderKeys = array_keys(Config::get('master.gender'));
        $bloodGroupKeys = array_keys(Config::get('master.blood_group'));

        $rules = [
            'first_name' => 'required|min:2',
            // 'last_name' => 'required_with:first_name|min:2',
            'father_name' => 'required|min:2',
            'mother_name' => 'required|min:2',
            'email' => 'required|unique:students,email|email',
            // 'aadhar_no' => 'nullable|unique:students,aadhar_no|digits_between:12,12',
            // 'pen_no' => 'nullable|unique:students,pan_no|digits_between:10,10',
            // 'appar_id' => 'nullable|unique:students,appar_id|digits_between:2,20',
            // 'roll_no' => 'nullable|unique:students,roll_no|digits_between:1,20',
            'contact' => 'required|digits_between:10,12',
            'other_contact' => 'nullable|digits_between:10,15',
            // 'gender' => 'required|in:' . implode(',', $genderKeys),
            'gender' => 'required',
            // 'social_category' => 'required|in:' . implode(',', $socialCategoryKeys),
            'social_category' => 'required',
            // 'blood_group' => 'required|in:' . implode(',', $bloodGroupKeys),
            'blood_group' => 'required',
            'dob' => 'required|date',
            'doa' => 'required|date',
        ];

        $rules['aadhar_no'] = [
            'nullable',
            'numeric',
            'digits:12',
            Rule::unique('students')->where(function ($query) use ($classOnly, $school_id) {
                return $query
                    ->where('class_id', $classOnly)
                    ->where('school_id', $school_id);
            }),
        ];

        $rules['pen_no'] = [
            'nullable',
            'string',
            'regex:/[A-Z]{5}[0-9]{4}[A-Z]{1}/',
            Rule::unique('students','pan_no')->where(function ($query) use ($classOnly, $school_id) {
                return $query
                    ->where('class_id', $classOnly)
                    ->where('school_id', $school_id);
            }),
        ];
        $rules['appar_id'] = [
            'nullable',
            Rule::unique('students')->where(function ($query) use ($classOnly, $sectionOnly, $school_id) {
                return $query
                    ->where('class_id', $classOnly)
                    ->where('school_id', $school_id);
            }),
        ];
        $rules['roll_no'] = [
            'required',
            Rule::unique('students')->where(function ($query) use ($classOnly, $sectionOnly, $school_id) {
                return $query
                    ->where('class_id', $classOnly)
                    ->where('school_id', $school_id);
            }),  // Only for update, safe to include
        ];

        $rules['contact_no'] = [
            'required',
            'numeric',
            'digits:10',
            Rule::unique('students', 'contact_no')
                ->where(function ($query) use ($classOnly, $school_id) {
                    return $query
                        ->where('class_id', $classOnly)
                        ->where('school_id', $school_id);
                })
                ,
        ];

        return $rules;
    }

    public function onFailure(Failure ...$failures)
    {
        $this->failures ??= [];
        $this->failures = array_merge($this->failures, $failures);
    }

    public function getSuccessCount()
    {
        return $this->successCount;
    }

    public function getFailures()
    {
        return $this->failures;
    }

    private function parseDate($date)
    {
        if (empty($date)) {
            return null;
        }
        if (is_numeric($date)) {
            try {
                return ExcelDate::excelToDateTimeObject($date);
            } catch (\Exception $e) {
                Log::error('Error converting Excel serial date:', ['date' => $date, 'error' => $e->getMessage()]);
                return null;
            }
        }
        // Handle text date in "dd-mm-yyyy" format as per your sample
        try {
            return DateTime::createFromFormat('d-m-Y', $date) ?: null;
        } catch (\Exception $e) {
            Log::warning('Invalid text date encountered:', ['date' => $date]);
            return null;
        }
    }
}
