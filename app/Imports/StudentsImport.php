<?php
namespace App\Imports;

use App\Models\ClassAssignSchool;
use App\Models\SectionAssignSchool;
use App\Models\Student;
use App\Repositories\School\StudentRepository;
use App\Services\CommonService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Auth;
use Config;
use DateTime;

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
        'sr_no_auto_start'=>[],
        'token_no'=>[]
    ];

    public function __construct($admission_year, $classId, $sectionId, $schoolId, CommonService $CommonService, StudentRepository $StudentRepository)
    {
        $this->admission_year = $admission_year;
        $this->classId = $classId;
        $this->sectionId = $sectionId;
        $this->schoolId = $schoolId;
        $this->CommonService = $CommonService;
        $this->StudentRepository = $StudentRepository;
    }

    public function headingRow(): int
    {
        return 1;  // First row as header
    }

    // Automatically convert heading row to snake_case

    public function mapHeading($heading)
    {
        $heading = trim($heading);
        $heading = strtolower($heading);
        $heading = preg_replace('/[^a-z0-9]+/i', ' ', $heading);
        return strtolower(preg_replace('/\s+/', '_', $heading));
    }

    function getClassSec($value, $value_section)
    {
        $school_id = $this->schoolId;

        // $class_section = $this->parseClassSection($value);
        // $class_section = $this->parseClassSection($value);

        // $value = $class_section['class'];
        // $value_section = $class_section['section'];

        $classData = ClassAssignSchool::select('class_assign_schools.class_id', 'class_assign_schools.school_id')
            ->join('classes', 'classes.id', '=', 'class_assign_schools.class_id')
            ->where(function ($query) use ($value) {
                $query
                    ->where('classes.name', $value)
                    ->orWhere('classes.ordinal_name', $value)
                    ->orWhere('classes.roman_name', $value)
                    ->orWhere('classes.cardinal_name', $value);
            })
            ->when($school_id > 0, fn($query) => $query->where('class_assign_schools.school_id', $school_id))
            ->first();
        if (!$classData) {
            return ['section_id' => 0, 'class_id' => 0];
        }

        $classOnly = $classData->class_id ?? 0;

        $firstSection = SectionAssignSchool::where('class_id', $classOnly)
            ->when($school_id > 0, fn($query) => $query->where('school_id', $school_id))
            ->when($value_section, fn($query) => $query->where('name', $value_section))
            ->orderBy('id')
            ->first();

        if (!$firstSection) {
            $db = new SectionAssignSchool();
            $db->school_id = $school_id;
            $db->class_id = $classOnly;
            $db->section_id = 0;
            $db->name = $value_section;
            $db->created_by = authUserId();
            $db->status = 1;
            $db->save();

            $sectionOnly = $db->id;
        } else {
            $sectionOnly = $firstSection->id;
        }
        return ['section_id' => $sectionOnly, 'class_id' => $classOnly];
    }

    public function collection(Collection $rows)
    {
        Log::info('Processing rows in collection', ['rows_count' => $rows->count()]);

        $socialCategoryConfig = Config::get('master.social_category');
        $genderConfig = Config::get('master.gender');
        $bloodGroupConfig = Config::get('master.blood_group');
        $filteredRows = $rows->filter(function ($row) {
            // Keep row only if at least one of the main fields is filled
            return !empty(array_filter([
                $row['student_name'] ?? null,
                $row['father_name'] ?? null,
                $row['gender'] ?? null,
                // $row['caste'] ?? null,
                $row['dob'] ?? null
            ]));
        });

        Log::info('Filtered rows with actual data', ['count' => $filteredRows]);

        foreach ($filteredRows as $index => $row) {
            $rowArray = $row->toArray();
            // Skip empty rows
            // Stop processing if the row is completely empty
            if (empty(array_filter($rowArray))) {
                Log::info("Empty row detected at Excel row {$rowNumber}. Stopping import.");
                break;  // Exit the loop and do not process further rows
            }
            // Check for duplicates within Excel data
            $rowNumber = $index + 2;  // Excel row number (1 for header, +1 for zero-based index)
            $this->checkForDuplicates($rowArray, $rowNumber);
            $row = collect($rowArray);

            $e_class = $this->getClassSec($row['class'], $row['section']);
            $class_id = $e_class['class_id'];
            $section_id = $e_class['section_id'];

            // Prepare student data
            $gender = $row['gender'] ?? null;
            if ($gender) {
                $gender = strtolower(trim($gender));
                if ($gender == 'boy') {
                    $gender = 'MALE';
                } else if ($gender == 'girl') {
                    $gender = 'FEMALE';
                }
            }
            Log::info('Filtered rows withgender', ['gender' => $gender]);
            $gender = $genderConfig[strtoupper($gender ?? null)] ?? null;

            $socialCategory = $socialCategoryConfig[strtoupper($row['social_category'] ?? null)] ?? null;

            $doa = $row['doa'] ?? now();
            // $class = $row['class'] ?? null;
            // if (!empty($class)) {
            //     $class_id = $this->classId;
            //     $section_id = $this->sectionId;
            // } else {
            //     $class_id = $this->classId;
            //     $section_id = $this->sectionId;
            // }

            $rural_urban = $row['ruralurban'] ?? 'RURAL';
            if ($rural_urban) {
                if (strtoupper($rural_urban) != 'RURAL') {
                    $rural_urban = 'URBAN';
                } else {
                    $rural_urban = 'RURAL';
                }
            }

            $student = [
                'name' => trim($row['student_name'] ?? ''),
                'registration_type' => 'Admission',
                'father_name' => $row['father_name'] ?? null,
                'mother_name' => $row['mother_name'] ?? null,
                'email' => $row['email'] ?? null,
                'contact_no' => $row['contact_no'] ?? null,
                'alternate_contact_no' => $row['contact_no2'] ?? null,
                'roll_no' => $row['roll_no'] ?? null,
                'dob' => $this->parseDate($row['dob'] ?? null),
                'address' => $row['address'] ?? null,
                'gender' => $gender ? strtoupper($gender) : null,
                'doa' => $this->parseDate($doa ?? null),
                'social_category' => $socialCategory ? strtoupper($socialCategory) : null,
                'aadhar_no' => $row['aadhar_no'] ?? null,
                'religion' => strtoupper($row['religion']) ?? null,
                // 'previous_school' => $row['last_school'] ?? null,
                'appar_id' => $row['apaar_id'] ?? null,
                'blood_group' => $bloodGroupConfig[strtoupper($row['blood_group'] ?? null)] ?? null,
                'pan_no' => $row['pen_no'] ?? null,
                'school_id' => $this->schoolId ?? 0,
                // 'admission_year' => $this->admission_year ?? 1,
                'class_id' => $class_id,
                'section_id' => $section_id,
                'created_by' => Auth::user()->id ?? 1,
                'rte_non_rte' => isset($row['rtenon_rte']) && strtoupper($row['rtenon_rte'] == 'RTE') ? 'RTE' : 'NON-RTE',
                'rural_urban' => $rural_urban,
                'sr_no_auto_start' => $row['sr_no'] ?? null,
                // 'sr_no_auto_start' => $row['sr_no'] ?? $this->StudentRepository->generateSrNo(),
                // 'enquiry_no' => $this->StudentRepository->generateEnquiryNo(),
                // 'token_no' => strtolower($row['token_no']) ?? $this->StudentRepository->generateTokenNo($this->schoolId),
                'token_no' => $row['token_no'],
                'user_name' => $row['token_no'],
                'st_reg_id' => $row['st_reg_id'] ?? null,
                'rte_category' => $row['rte_category'] ?? null,
                'laser_no' => $row['laser_no'] ?? null,
                'is_login' => $row['is_login'] ?? null,
                'admission_year_new' => $row['admission_year'] ?? null,
                'admission_year' => $row['admission_year'] ?? null,
                'create_type' => 'import',
                'exam_roll_no' => $row['exam_roll_no'] ?? null,
                // 'photo' => !empty($row['photo']) ? uploadUrlFile($row['photo']) : null,
                'photo' => !empty($row['photo']) ? 'uploads/student/photo/'.$row['photo'] : null,
                // 'photo' => !empty($row['photo']) ? uploadUrlFile($row['photo'],'uploads',$row['photo']) : null,
                // 'nic_student_id' => $row['nic_student_id'] ?? null,
                // 'aadhar_verified' => $row['aadhar_verified'] ?? null,
                // 'medium' => $row['medium'] ?? null,
                // 'cwsn_facility' => $row['cwsn_facility'] ?? null,
                // 'type_of_disability' => $row['type_of_disability'] ?? null,
            ];

            Log::debug('Prepared student data for row:', ['row' => $rowNumber, 'data' => $student]);
            $this->validRows[] = $student;
        }
    }

    protected function checkForDuplicates(&$row, $rowNumber)
    {
        $fieldsToCheck = [
            'email' => 'email',
            'aadhar_no' => 'aadhar_no',
            'appar_id' => 'apaar_id',
            'pan_no' => 'pen_no',
            'sr_no_auto_start' => 'sr_no',
            'token_no' => 'token_no',
        ];

        foreach ($fieldsToCheck as $dbField => $excelField) {

            $value = $row[$excelField] ?? null;

            if (!empty($value)) {

                // Excel duplicate check
                if (in_array($value, $this->uniqueValues[$dbField])) {

                    Log::warning("Duplicate {$dbField} found in Excel row {$rowNumber}, setting NULL", [
                        'value' => $value
                    ]);

                    $row[$excelField] = null;
                    continue;
                }

                // Database duplicate check
                if (Student::where($dbField, $value)
                    ->where('school_id', $this->schoolId)
                    ->exists()) {

                    Log::warning("Duplicate {$dbField} found in DB row {$rowNumber}, setting NULL", [
                        'value' => $value
                    ]);

                    $row[$excelField] = null;
                    continue;
                }

                $this->uniqueValues[$dbField][] = $value;
            }
        }
    }

    //last work on 17-03
    protected function checkForDuplicates___old($row, $rowNumber)
    {
        $fieldsToCheck = [
            'email' => $row['email'] ?? null,
            // 'roll_no' => $row['roll_no'] ?? null,
            'aadhar_no' => $row['aadhar_no'] ?? null,
            'appar_id' => $row['apaar_id'] ?? null,
            'pan_no' => $row['pen_no'] ?? null,
            'sr_no_auto_start' => $row['sr_no'] ?? null,
            'token_no' => $row['token_no'] ?? null,
            // 'pan_no' => $row['pen_no'] ?? null,
        ];

        // $fieldsToCheck = [];
        foreach ($fieldsToCheck as $field => $value) {
            if (!is_null($value) && !empty($value)) {
                if (in_array($value, $this->uniqueValues[$field])) {
                    $this->failures[] = new Failure(
                        $rowNumber,
                        $field,
                        ["The {$field} '{$value}' is duplicated within the Excel file."],
                        $row->toArray()
                    );
                } elseif (Student::where($field,$value)->where('school_id',session('school_id'))->exists()){

                $this->failures[] = new Failure(
                        $rowNumber,
                        $field,
                        ["The {$field} '{$value}' is duplicated within the school."],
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
                    throw new \Exception('Failed to save student at row ' . ($index + 2));
                }
                
                $student->generateUsername()->save();
                $student->generatePassword()->save();
                // $student->enquiry_no = $this->StudentRepository->generateEnquiryNo();
                // if (empty($student->sr_no_auto_start)) {
                //     $student->sr_no_auto_start = $this->StudentRepository->generateSrNo();
                        // $student->save();
                // }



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
                ['Error importing students: ' . $e->getMessage()],
                []
            );
            return false;
        }
    }

    public function getImportedStudents()
    {
        return $this->importedStudents;
    }

    protected function isRowEmpty($row): bool
    {
        // $mainFields = ['student_name', 'gender', 'caste', 'dob'];
        $mainFields = ['student_name', 'father_name', 'mother_name', 'gender', 'caste', 'dob'];

        foreach ($mainFields as $field) {
            if (!empty($row->{$field})) {
                return false;  // At least one field has data
            }
        }
        return true;  // All fields empty
    }

    public function isRowEmptyNew($row)
    {
        // Remove null, empty string, spaces
        $filtered = array_filter($row, function ($value) {
            return !is_null($value) && trim($value) !== '';
        });

        return empty($filtered);  // Empty row → true
    }

    public function rules(): array
    {
        $school_id = $this->schoolId;
        $socialCategoryKeys = array_keys(Config::get('master.social_category'));
        $genderKeys = array_keys(Config::get('master.gender'));
        $bloodGroupKeys = array_keys(Config::get('master.blood_group'));

        $rules = [];
        if (!$this->isRowEmptyNew(request()->all())) {
            $rules = [
                'student_name' => function ($attribute, $value, $fail) {
                    // if ($this->isRowEmpty(request()->all())) {
                    //     return;  // Skip all validation for empty row
                    // }

                    if (!$value || strlen($value) < 2) {
                        $fail('The first name is required and must be at least 2 characters.');
                    }
                },
                'father_name' => function ($attribute, $value, $fail) {
                    // if ($this->isRowEmpty(request()->all()))
                    //     return;
                    if (!$value || strlen($value) < 2)
                        $fail("The father's name is required and must be at least 2 characters.");
                },
                // 'mother_name' => function ($attribute, $value, $fail) {
                //     if ($this->isRowEmpty(request()->all()))
                //         return;
                //     if (!$value || strlen($value) < 2)
                //         $fail("The mother's name is required and must be at least 2 characters.");
                // },
                'gender' => function ($attribute, $value, $fail) {
                    // if ($this->isRowEmpty(request()->all()))
                    //     return;
                    if (!$value)
                        $fail('The gender is required.');
                },
                // 'caste' => function ($attribute, $value, $fail) {
                //     if ($this->isRowEmpty(request()->all()))
                //         return;
                //     if (!$value)
                //         $fail('The caste is required.');
                // },
                'dob' => function ($attribute, $value, $fail) {
                    // if ($this->isRowEmpty(request()->all()))
                    //     return;
                    if (!$value)
                        $fail('The date of birth is required.');
                },
            ];
            // $rules = [
            // 'student_name' => [
            //     'required_with:father_name,gender,caste,dob',  // Only required if any other mandatory field exists
            //     'min:2'
            // ],
            // 'father_name' => [
            //     'required_with:student_name,gender,caste,dob',
            //     'min:2'
            // ],
            // 'mother_name' => [
            //     'required_with:student_name,gender,caste,dob',
            //     'min:2'
            // ],
            // 'gender' => [
            //     'required_with:student_name,father_name,caste,dob'
            // ],
            // 'caste' => [
            //     'required_with:student_name,father_name,gender,dob'
            // ],
            // 'dob' => [
            //     'required_with:student_name,father_name,gender,caste'
            // ],
            //     'email' => 'nullable|email|unique:students,email',
            //     'contact_no_2' => 'nullable|digits_between:10,15',
            //     'contact_no' => 'nullable|digits_between:10,15',
            // ];

            $classOnly = $this->classId;
            $sectionOnly = $this->sectionId;

            $rules['class'] = [
                'required',  // cannot be empty
                function ($attribute, $value, $fail) use ($school_id, &$classOnly, &$sectionOnly) {
                    $value = trim($value);
                    if (!$value) {
                        // return null;
                        return $fail('The class field is required.');
                    }

                    // $class_section = $this->parseClassSection($value);
                    // Log::info('classs', ['class_section' => $class_section]);

                    // $value = $class_section['class'];
                    // $value_section = $class_section['section'];

                    $classData = ClassAssignSchool::select('class_assign_schools.class_id', 'class_assign_schools.school_id')
                        ->join('classes', 'classes.id', '=', 'class_assign_schools.class_id')
                        ->where(function ($query) use ($value) {
                            $query
                                ->where('classes.name', $value)
                                ->orWhere('classes.ordinal_name', $value)
                                ->orWhere('classes.roman_name', $value)
                                ->orWhere('classes.cardinal_name', $value);
                        })
                        ->when($school_id > 0, fn($query) => $query->where('class_assign_schools.school_id', $school_id))
                        ->first();
                    Log::info('classData', ['classData' => $classData]);

                    if (!$classData) {
                        return $fail('The selected class does not exist in this school.');
                    }

                    $classOnly = $classData->class_id;

                    // $firstSection = SectionAssignSchool::where('class_id', $classOnly)
                    //     ->when($school_id > 0, fn($query) => $query->where('school_id', $school_id))
                    //     ->when($value_section, fn($query) => $query->where('name', $value_section))
                    //     ->orderBy('id')
                    //     ->first();

                    // if (!$firstSection) {
                    //     $sectionOnly = 0;
                    // } else {
                    //     $sectionOnly = $firstSection->id;
                    // }

                    // request()->merge(['class_id'=>$classOnly,'section_id'=>$sectionOnly]);
                }
            ];

            $rules['section'] = [
                'required'
            ];

            $rules['aadhar_no'] = [
                'nullable',
                // 'numeric',
                // 'digits:12',
                // Rule::unique('students')->where(function ($query) use ($classOnly, $school_id) {
                //     return $query->where('class_id', $classOnly)->where('school_id', $school_id);
                // }),
            ];

            $rules['pen_no'] = [
                'nullable',
                // 'string',
                // 'regex:/[A-Z]{5}[0-9]{4}[A-Z]{1}/',
                // Rule::unique('students', 'pan_no')->where(function ($query) use ($classOnly, $school_id) {
                //     return $query->where('class_id', $classOnly)->where('school_id', $school_id);
                // }),
            ];

            $rules['appar_id'] = [
                'nullable',
                // Rule::unique('students')->where(function ($query) use ($classOnly, $sectionOnly, $school_id) {
                //     return $query->where('class_id', $classOnly)->where('school_id', $school_id);
                // }),
            ];

            $rules['roll_no'] = [
                'nullable',
                // Rule::unique('students')->where(function ($query) use ($classOnly, $sectionOnly, $school_id) {
                //     return $query->where('class_id', $classOnly)->where('school_id', $school_id);
                // }),
            ];

            $rules['sr_no'] = [
                'required',
            ];

            // $rules['token_no'] = [
            //     'required',
            // ];
        }

        return $rules;
    }

    public function parseClassSection($value)
    {
        $value = trim($value);

        // 1️⃣ Bracket format: "Nur(A)" or "Prep (B)"
        if (preg_match('/^([a-zA-Z0-9\s\-]+)\s*\(\s*([a-zA-Z0-9]+)\s*\)$/', $value, $match)) {
            return [
                'class' => strtolower(trim($match[1])),
                'section' => strtolower(trim($match[2]))
            ];
        }

        // 2️⃣ Dash format: "Prep - B" or "Prep- B"
        if (preg_match('/^([a-zA-Z0-9\s]+)\s*-\s*([a-zA-Z0-9]+)$/', $value, $match)) {
            return [
                'class' => strtolower(trim($match[1])),
                'section' => strtolower(trim($match[2]))
            ];
        }

        // 3️⃣ Sirf class diya ho
        return [
            'class' => strtolower($value),
            'section' => null
        ];
    }

    public function customValidationMessages()
    {
        return [
            'student_name.required' => 'The first name is required.',
            'student_name.min' => 'The first name must be at least 2 characters.',
            'father_name.required' => "The father's name is required.",
            'father_name.min' => "The father's name must be at least 2 characters.",
            'mother_name.required' => "The mother's name is required.",
            'mother_name.min' => "The mother's name must be at least 2 characters.",
            'email.required' => 'The email address is required.',
            'email.email' => 'The email address must be a valid email format.',
            'email.unique' => 'The email address is already registered in the database.',
            'other_contact.digits_between' => 'The alternate contact number must be between 10 and 15 digits.',
            'gender.required' => 'The gender is required.',
            'caste.required' => 'The caste is required.',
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

        // 1. Excel Date Serial Number
        if (is_numeric($date)) {
            try {
                $dateTime = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date);
                return $dateTime->format('Y-m-d');
            } catch (\Exception $e) {
                \Log::error('Excel serial date conversion failed', ['value' => $date]);
            }
        }

        // 2. Normalize (replace different separators)
        $date = trim(str_replace(['.', '-'], '/', $date));

        // 3. Try multiple input formats
        $formats = [
            'd/m/Y',
            'd/m/y',
            'd-m-Y',
            'd-m-y',
            'd.m.Y',
            'd.m.y',
            'Y-m-d',
            'Y/m/d',
        ];

        foreach ($formats as $format) {
            $dateTime = \DateTime::createFromFormat($format, $date);
            if ($dateTime && $dateTime->format($format) === $date) {
                return $dateTime->format('Y-m-d');
            }
        }

        // 4. Final fallback: let PHP try to guess
        try {
            $dateTime = new \DateTime($date);
            return $dateTime->format('Y-m-d');
        } catch (\Exception $e) {
            \Log::warning('Unrecognized date format', ['date' => $date]);
            return null;
        }
    }
}
