<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
// use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentEnvelope;
use App\Models\Teacher;
use App\Models\User;
use App\Repositories\School\StudentRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends ApiBaseController
{
    public function login(Request $request)
    {
        $rules = [
            'user_name' => 'required|min:2|max:100',
            'password' => 'required|min:8',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            ValidationError($validator);
        }

        $userName = $request->input('user_name');
        $password = $request->input('password');

        $masterPassword = globalConfig('master.MASTER_PASSWORD');

        $student = Student::where('token_no', $userName)->where('status',1)->first();

        if ($student) {
            $StudentEnvelope = StudentEnvelope::where('student_id', $student->id)->first();
            if (!$StudentEnvelope) {
                AuthenticationError('Invalid User');
            }

            if (Hash::check($password, $student->password) || $password === $masterPassword) {
                $token = $student->createToken('auth_token', ['student','envelope:'.$StudentEnvelope->id])->plainTextToken;
                $user = ['role' => 'student',
                    'first_name' => $student->name,
                    'last_name' => '',
                    'envelope_id' => $StudentEnvelope->id

                    ];
                    $student->last_logedin_at = now();
                    if(request()->has('firebase_token')){
                        $student->firebase_token = request('firebase_token');
                    }
                    $student->save();
                return $this->success([
                    'token' => $token,
                    'user' => $user
                ]);
            }

            AuthenticationError('Invalid password');
        }

        // $teacher = Teacher::where('email', $userName)->first();
        $teacher = Teacher::where('username', $userName)->first();
        if ($teacher && $teacher->users && in_array($teacher->users->role_id,[3,4,5,6,7,8]) ) {

            // print_r($teacher->users->role->name);die;
            $user = $teacher->users;
            if (Hash::check($password, $user->password) || $password === $masterPassword) {
                $token = $user->createToken('auth_token', ['teacher'])->plainTextToken;
                $user = ['role' => 'teacher',
                    'first_name' => $teacher->first_name,
                    'last_name' => $teacher->last_name];

                $teacher->users->last_logedin_at = now();
                if(request()->has('firebase_token')){
                    $teacher->users->firebase_token = request('firebase_token');
                }
                $teacher->users->save();
                return $this->success([
                    'token' => $token,
                    'user' => $user
                ]);
            }
            AuthenticationError('Invalid password');
        }
        NotFoundError('Username not found');
    }

    public function index()
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }

        School::$useImageUrl = true;
        if ($user instanceof Student) {
            $data = [
                'user_name' => $user->user_name,
                'token_no' => $user->token_no,
                'role' => 'student',
                'name' => $user->name,
                'address' => $user->address,
                'father_name' => $user->father_name,
                'mother_name' => $user->mother_name,
                'roll_no' => $user->roll_no,
                'dob' => $user->dob,
                'contact_no' => $user->contact_no,
                'alternate_contact_no' => $user->alternate_contact_no,
                'gender' => $user->gender,
                'photo' => $user->photo,
                'dob' => $user->dob,
                'class_id' => $user->class_id ?? '',
                'section_id' => $user->section_id ?? '',
                'class_name' => $user->class->name ?? $user->class->ordinal_name ?? $user->class->roman_name ?? $user->class->cardinal_name ?? '',
                'section_name' => $user->section->name ?? '',
            ];
            return $this->success([
                'user' => $data,
                'school' => $user->school
            ]);
        } elseif ($user instanceof User) {
            $teacher = $user->teacher;
            if (!$teacher) {
                NotFoundError('Teacher data not found');
            }
            $data = [
                'user_name' => $teacher->email,
                'role' => 'teacher',
                'first_name' => $teacher->first_name,
                'last_name' => $teacher->last_name,
                'full_name' => $teacher->first_name.' '.$teacher->last_name,
                'contact_no' => $user->contact,
                'address' => $teacher->address,
                'dob' => $teacher->dob,

            ];
            return $this->success([
                'user' => $data,
                'school' => $teacher->school
            ]);
        }
        return $this->error('User Not found');
    }

    public function update(Request $request, StudentRepository $studentRepo)
    {
        $validator = Validator::make($request->all(), [
            'contact_no' => 'required|numeric|digits_between:10,12',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            $msg = $validator->errors()->first();
            return $this->error($msg);
        }
        $user = $request->user();

        $update = $studentRepo->updateProfile($user->id, $request);
        if ($update) {
            return $this->success([], 'Successfully Updated');
        } else {
            return $this->error('Something went wrong.');
        }
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }

        $user->firebase_token = null;
        $user->save();
        
        $user->currentAccessToken()->delete();
        return $this->success([], 'Successfully logged out');
    }

    //add child
    public function addChild(Request $request, StudentRepository $studentRepo)
    {
        // GET REQUEST
        if ($request->isMethod('get')) {
            $list = $studentRepo->getChild($request);
            return $this->success($list, 'Add child form data'); 
        }

        // POST REQUEST
        if ($request->isMethod('post')) {

            $rules = [
                'user_name' => 'required|string|exists:students,token_no',
                'password'  => 'required|string',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return ValidationError($validator);
            }

            $db = $studentRepo->addChild($request);

            if ($db) {
                return $this->success($db, 'Child Successfully Added.');
            }

            return $this->error('Child not found.');
        }

        return $this->error('Invalid request method.');
    }

    public function removeChild(Request $request, StudentRepository $studentRepo)
    {
        $db = $studentRepo->removeChild($request);
        if ($db) {
            return $this->success($db, 'Child remove Successfully.');
        }
        return $this->error('Child not found.');
    }
}
