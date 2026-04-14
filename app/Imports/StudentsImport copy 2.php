<?php
namespace App\Imports;

use App\Models\Student;
use App\Repositories\School\StudentRepository;
use App\Services\CommonService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Auth;
use Config;
use DateTime;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class StudentsImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{
    protected $successCount = 0;
    protected $failures = [];
    protected $importedStudents = [];
    protected $classId;
    protected $sectionId;
    protected $schoolId;
    protected $admission_year;
    protected $CommonService;
    protected $StudentRepository;
    protected $validRows = [];
    protected $uniqueValues = [
        'email' => [],
        'roll_no' => [],
        'aadhar_no' => [],
        'appar_id' => [],
        'pan_no' => [],
    ];

    public function __construct($admission_year,$classId, $sectionId, $schoolId, CommonService $CommonService, StudentRepository $StudentRepository)
    {
        $this->admission_year = $admission_year;
        $this->classId = $classId;
        $this->sectionId = $sectionId;
        $this->schoolId = $schoolId;
        $this->CommonService = $CommonService;
        $this->StudentRepository = $StudentRepository;
    }

    public function collection(Collection $rows)
    {
        Log::info('Processing rows in collection', ['rows_count' => $rows->count()]);

        $socialCategoryConfig = Config::get('master.social_category');
        $genderConfig = Config::get('master.gender');
        $bloodGroupConfig = Config::get('master.blood_group');

        foreach ($rows as $index => $row) {
            // Skip empty rows
            if (empty(array_filter($row->toArray()))) {
                continue;
            }

            // Check for duplicates within Excel data
            $rowNumber = $index + 2; // Excel row number (1 for header, +1 for zero-based index)
            $this->checkForDuplicates($row, $rowNumber);

            // Prepare student data
            $gender = $genderConfig[strtoupper($row['gender'] ?? null)] ?? null;
            $socialCategory = $socialCategoryConfig[strtoupper($row['social_category'] ?? null)] ?? null;

            $student = [
                'name' => trim($row['first_name'] ?? ''),
                'registration_type' => 'Admission',
                'father_name' => $row['father_name'] ?? null,
                'mother_name' => $row['mother_name'] ?? null,
                'email' => $row['email'] ?? null,
                'contact_no'=> $row['contact'] ?? null,
                'alternate_contact_no' => $row['other_contact'] ?? null,
                'roll_no' => $row['roll_no'] ?? null,
                'dob' => $this->parseDate($row['dob'] ?? null),
                'address' => $row['address'] ?? null,
                'gender' => $gender ? strtoupper($gender) : null,
                'doa' => $this->parseDate($row['doa'] ?? null),
                'social_category' => $socialCategory ? strtoupper($socialCategory) : null,
                'aadhar_no' => $row['aadhar_no'] ?? null,
                'previous_school' => $row['last_school'] ?? null,
                'appar_id' => $row['apaar_id'] ?? null,
                'blood_group' => $bloodGroupConfig[strtoupper($row['blood_group'] ?? null)] ?? null,
                'pan_no' => $row['pen_no'] ?? null,
                'school_id' => $this->schoolId ?? 0,
                'admission_year' => $this->admission_year ?? 1,
                'class_id' => $this->classId,
                'section_id' => $this->sectionId,
                'created_by' => Auth::user()->id ?? 1,
                'rte_non_rte' => 'NON-RTE',
                'rural_urban' => 'RURAL',
                'sr_no_auto_start' => $this->StudentRepository->generateSrNo(),
                'enquiry_no' => $this->StudentRepository->generateEnquiryNo(),
                'photo' => !empty($row['photo']) ? uploadUrlFile($row['photo']) : null,
            ];

            Log::debug('Prepared student data for row:', ['row' => $rowNumber, 'data' => $student]);
            $this->validRows[] = $student;
        }
    }

    protected function checkForDuplicates($row, $rowNumber)
    {
        $fieldsToCheck = [
            'email' => $row['email'] ?? null,
            'roll_no' => $row['roll_no'] ?? null,
            'aadhar_no' => $row['aadhar_no'] ?? null,
            'appar_id' => $row['apaar_id'] ?? null,
            'pan_no' => $row['pen_no'] ?? null,
        ];

        foreach ($fieldsToCheck as $field => $value) {
            if (!is_null($value) && !empty($value)) {
                if (in_array($value, $this->uniqueValues[$field])) {
                    $this->failures[] = new Failure(
                        $rowNumber,
                        $field,
                        ["The {$field} '{$value}' is duplicated within the Excel file."],
                        $row->toArray()
                    );
                } else {
                    $this->uniqueValues[$field][] = $value;
                }
            }
        }
    }

    public function saveValidRows()
    {
        if (!empty($this->failures)) {
            Log::info('Validation or duplicate failures detected, skipping save.');
            return false;
        }

        try {
            DB::beginTransaction();

            foreach ($this->validRows as $index => $studentData) {
                Log::info('Attempting to save student data:', ['index' => $index, 'data' => $studentData]);

                $student = new Student($studentData);
                if (!$student->save()) {
                    Log::error('Failed to save student:', $student->getAttributes());
                    throw new \Exception("Failed to save student at row " . ($index + 2));
                }

                $student->generateUsername()->save();
                $student->generatePassword()->save();

                $this->successCount++;
                $this->importedStudents[] = $student->toArray();
            }

            DB::commit();
            Log::info('All students saved successfully, transaction committed.', ['success_count' => $this->successCount]);
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error during student import, transaction rolled back:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            $this->failures[] = new Failure(
                0,
                'general',
                ["Error importing students: " . $e->getMessage()],
                []
            );
            return false;
        }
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
            'father_name' => 'required|min:2',
            'mother_name' => 'required|min:2',
            'email' => 'required|unique:students,email|email',
            'other_contact' => 'nullable|digits_between:10,15',
            'contact' => 'required|digits_between:10,15',
            'gender' => 'required',
            'social_category' => 'required',
            'blood_group' => 'required',
            'dob' => 'required|date',
            'doa' => 'required|date',
        ];

        $rules['aadhar_no'] = [
            'nullable',
            'numeric',
            'digits:12',
            Rule::unique('students')->where(function ($query) use ($classOnly, $school_id) {
                return $query->where('class_id', $classOnly)->where('school_id', $school_id);
            }),
        ];

        $rules['pen_no'] = [
            'nullable',
            'string',
            'regex:/[A-Z]{5}[0-9]{4}[A-Z]{1}/',
            Rule::unique('students', 'pan_no')->where(function ($query) use ($classOnly, $school_id) {
                return $query->where('class_id', $classOnly)->where('school_id', $school_id);
            }),
        ];

        $rules['appar_id'] = [
            'nullable',
            Rule::unique('students')->where(function ($query) use ($classOnly, $sectionOnly, $school_id) {
                return $query->where('class_id', $classOnly)->where('school_id', $school_id);
            }),
        ];

        $rules['roll_no'] = [
            'required',
            Rule::unique('students')->where(function ($query) use ($classOnly, $sectionOnly, $school_id) {
                return $query->where('class_id', $classOnly)->where('school_id', $school_id);
            }),
        ];

        return $rules;
    }

    public function customValidationMessages()
    {
        return [
            'first_name.required' => 'The first name is required.',
            'first_name.min' => 'The first name must be at least 2 characters.',
            'father_name.required' => 'The father\'s name is required.',
            'father_name.min' => 'The father\'s name must be at least 2 characters.',
            'mother_name.required' => 'The mother\'s name is required.',
            'mother_name.min' => 'The mother\'s name must be at least 2 characters.',
            'email.required' => 'The email address is required.',
            'email.email' => 'The email address must be a valid email format.',
            'email.unique' => 'The email address is already registered in the database.',
            'other_contact.digits_between' => 'The alternate contact number must be between 10 and 15 digits.',
            'gender.required' => 'The gender is required.',
            'social_category.required' => 'The social category is required.',
            'blood_group.required' => 'The blood group is required.',
            'dob.required' => 'The date of birth is required.',
            'dob.date' => 'The date of birth must be a valid date.',
            'doa.required' => 'The date of admission is required.',
            'doa.date' => 'The date of admission must be a valid date.',
            'aadhar_no.numeric' => 'The Aadhar number must be numeric.',
            'aadhar_no.digits' => 'The Aadhar number must be exactly 12 digits.',
            'aadhar_no.unique' => 'The Aadhar number is already registered for this class and school.',
            'pen_no.regex' => 'The PAN number must follow the format: 5 letters, 4 digits, 1 letter (e.g., ABCDE1234F).',
            'pen_no.unique' => 'The PAN number is already registered for this class and school.',
            'appar_id.unique' => 'The APAAR ID is already registered for this class and school.',
            'roll_no.required' => 'The roll number is required.',
            'roll_no.unique' => 'The roll number is already registered for this class and school.',
        ];
    }

    public function onFailure(Failure ...$failures)
    {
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
                $dateTime = ExcelDate::excelToDateTimeObject($date);
                return $dateTime->format('Y-m-d');
            } catch (\Exception $e) {
                Log::error('Error converting Excel serial date:', ['date' => $date, 'error' => $e->getMessage()]);
                return null;
            }
        }

        try {
            $dateTime = DateTime::createFromFormat('d-m-Y', $date);
            if ($dateTime === false) {
                Log::warning('Invalid text date encountered:', ['date' => $date]);
                return null;
            }
            return $dateTime->format('Y-m-d');
        } catch (\Exception $e) {
            Log::warning('Invalid text date encountered:', ['date' => $date, 'error' => $e->getMessage()]);
            return null;
        }
    }
}
