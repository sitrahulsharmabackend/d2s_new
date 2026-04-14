<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class Student extends Model
{
    use HasApiTokens, HasFactory, SoftDeletes;

    // public $timestamps = false;
    public static bool $useImageUrl = true;

    // protected $fillable = [
    //     'name',
    //     'registration_type',
    //     'father_name',
    //     'mother_name',
    //     'email',
    //     'contact_no',
    //     'alternate_contact_no',
    //     'roll_no',
    //     'dob',
    //     'address',
    //     'gender',
    //     'doa',
    //     'social_category',
    //     'aadhar_no',
    //     'previous_school',
    //     'appar_id',
    //     'blood_group',
    //     'pan_no',
    //     'school_id',
    //     'class_id',
    //     'section_id',
    //     'created_by',
    //     'rte_non_rte',
    //     'rural_urban',
    //     'sr_no_auto_start',
    //     'enquiry_no',
    //     'photo',
    //     'admission_year'
    //     // Add any other fields that might be mass-assigned
    // ];

    protected $fillable = [
        'sr_no_auto_start',
        'name',
        'registration_type',
        'father_name',
        'mother_name',
        'dob',
        'gender',
        'contact_no',
        'alternate_contact_no',
        'address',
        'description',
        'rural_urban',
        'rte_non_rte',
        'doa',
        'aadhar_no',
        'social_category',
        'religion',
        'admission_year',
        'blood_group',
        'pan_no',
        'roll_no',
        'email',
        'user_name',
        'password',
        'class_id',
        'section_id',
        'previous_school',
        'passing_year',
        'previous_class',
        'passing_percentage',
        'school_id',
        'photo',
        'allot_type',
        'bus_id',
        'bus_route_id',
        'hostel_id',
        'document1',
        'document2',
        'document3',
        'document4',
        'appar_id',
        'enquiry_reg_fees',
        'enquiry_no',
        'exam_fees',
        'admission_fees',
        'status',
        'created_by',
        'updated_by',
        'nic_student_id',
        'aadhar_verified',
        'medium',
        'cwsn_facility',
        'type_of_disability',
        'token_no',
        'st_reg_id',
        'rte_category',
        'laser_no',
        'is_login',
        'admission_year_new',
        'create_type',
        'exam_roll_no',
    ];

    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function section()
    {
        return $this->belongsTo(SectionAssignSchool::class, 'section_id');
        // return $this->belongsTo(Section::class, 'section_id');
    }

     public function assignClasses()
    {
        return $this->belongsTo(ClassAssignSchool::class, 'class_id', 'class_id');
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'school_id');
    }

    public function session()
    {
        return $this->belongsTo(Session::class, 'admission_year');
    }

    public static function defaultImage(?string $path): string
    {
        return url('images/default.jpg');
    }

    public static function resolveImage(?string $path, ?string $type = ''): ?string
    {
        if (!self::$useImageUrl) {
            return $path;
        }
        if (!$path || !file_exists($path)) {
            return self::defaultImage($type);
        }

        // return public_path($path);
        return url($path);
    }

    public function getPhotoAttribute($value)
    {
        return self::resolveImage($value, '');
    }

    public function generateUsername()
    {
        if(empty($this->user_name))
        {
            $school = $this->school;  // Access the related School model
            $code = $school ? $school->code : 'user';  // Fetch the 'code' attribute or use a fallback
            $this->user_name = strtolower($code . 's' . $this->id);  // Generate username
        }else{
            $this->user_name = $this->user_name;  // Generate username
        }


        if(empty($this->token_no)){
            $this->token_no =  $this->user_name;
        }

        return $this;
    }

    public function generatePassword()
    {
        $formattedDob = Carbon::parse($this->dob)->format('dmY');
        $this->password = Hash::make($formattedDob);

        return $this;
    }

    public function generateUsername_old()
    {
        $nameParts = explode(' ', $this->name);
        $firstName = $nameParts[0] ?? 'student';
        $lastName = $nameParts[1] ?? '';
        $className = $this->class ? Str::slug($this->class->name) : 'class';
        $sectionName = $this->section ? Str::slug($this->section->name) : 'section';

        $baseUsername = Str::lower(
            Str::slug($firstName . '.' . $lastName . '.' . $className . '.' . $sectionName)
        );
        $username = $baseUsername;
        $counter = 1;

        while (self::where('user_name', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        $this->user_name = $username;

        return $this;
    }

    public function generatePassword_old()
    {
        $length = rand(8, 12);
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*';
        $password = substr(str_shuffle($characters), 0, $length);
        // Alternative: Deterministic password (e.g., first 3 letters of name + roll_no + year)
        // $password = strtolower(substr($this->name, 0, 3)) . $this->roll_no . $this->admission_year;

        $this->password = Hash::make($password);

        return $password;  // Return plain password for feedback (e.g., email or display)
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function studentDocument()
    {
        return $this->belongsTo(StudentDocument::class,'id','student_id');
    }

    public function enrollments()
    {
        return $this->hasMany(StudentEnvelope::class, 'student_id', 'id');
    }

    public function enroll()
    {
        return $this->hasOne(StudentEnvelope::class, 'student_id', 'id')
                ->latestOfMany();
    }

    protected static function booted()
    {
        parent::booted();

        self::generateMissingTokens();
        // self::generateMissingPassword();
        static::created(function ($student) {
            $student->generateTokenIfMissing();

            StudentEnvelope::create([
                'student_id' => $student->id,
                'school_id' => $student->school_id,
                'session_id' => currentYear()->id,
                'class_id' => $student->class_id,
                'section_id' => $student->section_id,
                'roll_no' => $student->roll_no,
                'status' => 1,
                'created_at' => now(),
                'created_by' => authUserId() ?? 1,
            ]);
        });

        // Promotion (When a student is promoted)
        static::updated(function ($student) {

            if ($student->isDirty(['class_id', 'section_id'])) {

                StudentEnvelope::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'session_id' => currentYear()->id
                    ],
                    [
                        'school_id' => $student->school_id,
                        'class_id' => $student->class_id,
                        'section_id' => $student->section_id,
                        'roll_no' => $student->roll_no,
                        'status' => $student->status,
                        'created_by' => authUserId() ?? 1
                    ]
                );

            }
        });

        static::deleting(function ($student) {
            $student->enrollments()->delete();
        });
    }

    // 🔹 Reusable method

    public function generateTokenIfMissing()
    {
        if ($this->token_no) {
            return;
        }

        $school = $this->school;
        $code = $school ? $school->code : 'user';

        $token = $code . 'S' . $this->id;

        // Avoid infinite loop
        $this->updateQuietly([
            'token_no' => $token,
        ]);
    }

    // 🔹 Static method for password
    public static function generateMissingPassword()
    {
        static::chunkById(100, function ($students) {
            foreach ($students as $student) {
                $student->generatePassword();
                $student->save();
            }
        });
    }

    // 🔹 Static method for old NULL tokens
    public static function generateMissingTokens()
    {
        static::whereNull('token_no')
            ->with('school')
            ->chunkById(100, function ($students) {
                foreach ($students as $student) {
                    $student->generateTokenIfMissing();
                }
            });
    }
}
