<?php

namespace App\Http\Middleware;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Closure;

class TeacherApi
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth('sanctum')->user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'msg' => 'Unauthenticated'
            ], 401);
        }
        if (!$user instanceof User) {
            return response()->json([
                'status' => false,
                'msg' => 'Only teachers are allowed'
            ], 403);
        }

        $token = $user->currentAccessToken();

        $Teacher = Teacher::with('subjectTeacher')->where('user_id', $user->id)->first();
        $TeacherSubject = array_column($Teacher->SubjectTeacher ? $Teacher->SubjectTeacher->toArray() : [], 'subject_id');
        $request->merge([
            'teacher_details' => $Teacher,
            'teacher_subject_id'=>$TeacherSubject,
            'request_teacher_id' => $Teacher->id,
            'request_school_id' => $Teacher->school_id,
            'request_session_id' => $Teacher->sessionid,
            'school_id' => $Teacher->school_id,
            'request_teacher_user_id' => $Teacher->user_id,
        ]);

        // return response()->json(['s'=>auth()->user()]);

        return $next($request);
    }
}
