<?php

namespace App\Http\Controllers\Api;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Exceptions\NotFoundException;
use Illuminate\Validation\ValidationException;
class AuthController extends Controller
{
    public function login(Request $request)
    {
        $rules = [
            'user_name' => 'required|min:5|max:20',
            'password' => 'required|min:8',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            ValidationError($validator);
        }


        $userName = $request->input('user_name');
        $password = $request->input('password');
        $masterPassword = globalConfig('master.MASTER_PASSWORD');

        $student = Student::where('user_name', $userName)->first();
        if ($student) {
            if (Hash::check($password, $student->password) || $password === $masterPassword) {
                $token = $student->createToken('auth_token')->plainTextToken;
                return response()->json([
                    'error' => '',
                    'status_code' => 200,
                    'message' => 'SuccessFully Logged IN.',
                    'data' => ['role' => 'student',
                    'first_name' => $student->name,
                    'last_name' => ''],
                    'status'=>true,
                    'token' => $token,
                ], 200);
            }
            AuthenticationError('Invalid password');
        }

        $teacher = Teacher::where('email', $userName)->where('role_id',4)->first();
        if ($teacher && $teacher->user) {
            $user = $teacher->user;
            if (Hash::check($password, $user->password) || $password === $masterPassword) {
                $token = $user->createToken('auth_token')->plainTextToken;
                return response()->json([
                    'error' => '',
                    'status_code' => 200,
                    'message' => 'SuccessFully Logged IN.',
                    'data' => ['role' => 'teacher',
                    'first_name' => $teacher->first_name,
                    'last_name' => $teacher->last_name],
                    'status'=>true,
                    'token' => $token,
                ], 200);
            }

            AuthenticationError('Invalid password');
        }
        throw new NotFoundError('Username not found');
    }

    public function profile()
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }

        if ($user instanceof Student) {
            return response()->json([
                'user_name' => $user->user_name,
                'role' => 'student',
                'name' => $user->name,
                'father_name' => $user->father_name,
                'mother_name' => $user->mother_name,
                'roll_no' => $user->roll_no,
                'dob' => $user->dob,
                'contact_no' => $user->contact_no,
                'gender' => $user->gender,
                'photo' => $user->photo,
                'dob' => $user->dob,
            ]);
        } elseif ($user instanceof User) {
            $teacher = $user->teacher;
            if (!$teacher) {
                NotFoundError('Teacher data not found');
            }
            return response()->json([
                'user_name' => $teacher->user_name,
                'role' => 'teacher',
                'first_name' => $teacher->first_name,
                'last_name' => $teacher->last_name
            ]);
        }
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }

        $user->currentAccessToken()->delete();
        return response()->json(['message' => 'Successfully logged out']);
    }

}
