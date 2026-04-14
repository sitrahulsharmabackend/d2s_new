<?php

namespace App\Http\Middleware;

use App\Models\Student;
use App\Models\StudentEnvelope;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Closure;

class StudentApi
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
        // if (!$user instanceof Student) {
        //     return response()->json([
        //         'status' => false,
        //         'msg' => 'Only students are allowed'
        //     ], 403);
        // }
        // print_r($user->role);die;
        // if ($user->role !== 'student') {
        //     return response()->json([
        //         'status' => false,
        //         'msg' => 'Only students are allowed'
        //     ], 403);
        // }

        $token = $user->currentAccessToken();
        $abilities = $token?->abilities;
        $envelopeAbility = collect($abilities)
            ->first(fn($a) => str_starts_with($a, 'envelope:'));

        $envelopeId = $envelopeAbility
            ? (int) str_replace('envelope:', '', $envelopeAbility)
            : null;
        $studentId = $user->id;
        $envelope = StudentEnvelope::where('id', $envelopeId)->first();
        if (!$envelope) {
            return response()->json([
                'status' => false,
                'msg' => 'Student Not Registered'
            ], 403);
        }

        $request->merge([
            'envelope_details' => $envelope
        ]);

        // ✅ request me merge
        $request->merge([
            'request_student_id' => $studentId,
            'request_envelope_id' => $envelopeId,
            'request_school_id' => $envelope->school_id,
            'request_session_id' => $envelope->session_id,
            'request_class_id' => $envelope->class_id,
            'request_section_id' => $envelope->section_id,
        ]);

        return $next($request);
    }
}
