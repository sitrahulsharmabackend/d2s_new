<?php

namespace App\Services\Notification;

use App\Enums\RecipientType;
use App\Models\{StudentEnvelope, Student};
use App\Models\User;
use App\Repositories\School\HostelRepository;
use App\Repositories\School\StudentRepository;
use App\Repositories\School\TeacherRepository;
use Illuminate\Support\Facades\Log;

class RecipientResolverService
{
    private $hostelRepo;
    private $StudentRepository;
    private $teacherRepo;

    public function __construct(StudentRepository $StudentRepository, HostelRepository $hostelRepo, TeacherRepository $teacherRepo)
    {
        $this->hostelRepo = $hostelRepo;
        $this->StudentRepository = $StudentRepository;
        $this->teacherRepo = $teacherRepo;
    }

    public function resolve(RecipientType $type, array $request = [])
    {
        $data = $request['filters'] ?? [];
        $school_id = $request['school_id'] ?? null;
        $session_id = $request['session_id'] ?? null;

        // ---------------- Teacher Filter ----------------
        $staffIds = (array) ($data['staff_ids'] ?? []);
        $teacher_filter = [];

        Log::info('Staff IDs received', ['staff_ids' => $staffIds]);

        if (!in_array('ALL', $staffIds, true) && count($staffIds)) {
            $teacher_filter = ['teachers.user_id' => $staffIds];
            Log::info('Teacher filter applied', ['filter' => $teacher_filter]);
        } else {
            Log::info('Teacher filter NOT applied (ALL staff selected)', ['staff_ids' => $staffIds]);
        }

        // ---------------- Base Student Query ----------------
        $studentQuery = $this->StudentRepository->getStudentQuery($school_id, $session_id);

        // ---------------- Match Recipient Type ----------------
        return match ($type) {
            RecipientType::ALL_STUDENTS => $studentQuery->whereNotNull('students.firebase_token')->get(),
            RecipientType::ALL_STUDENT_STAFF => $studentQuery->whereNotNull('students.firebase_token')->get()->concat(
                $this->teacherRepo->allStaff([], ['teachers.user_id as id','users.firebase_token'])
            ),
            RecipientType::STAFF => $this->teacherRepo->allStaff($teacher_filter, ['teachers.user_id as id','users.firebase_token']),
            RecipientType::CLASS_WISE => $studentQuery->whereNotNull('students.firebase_token')
                ->when(!empty($data['class_ids'] ?? []), function ($q) use ($data) {
                    $q->whereIn('student_envelopes.class_id', $data['class_ids']);
                })
                ->get(),
            RecipientType::STUDENT => $studentQuery->whereNotNull('students.firebase_token')
                ->when(!empty($data['student_ids'] ?? []) && !in_array('ALL', $data['student_ids'], true), function ($q) use ($data) {
                    $q->whereIn('student_envelopes.id', $data['student_ids']);
                })
                ->get(),

            RecipientType::HOSTEL_STUDENT => $studentQuery->whereNotNull('students.firebase_token')
                ->when(!empty($data['hostel_ids'] ?? []) && !in_array('ALL', $data['hostel_ids'], true), function ($q) use ($data) {
                    $q->whereIn('students.hostel_id', $data['hostel_ids']);
                })
                ->whereNotNull('students.hostel_id')
                ->get(),

            RecipientType::TRANSPORT_STUDENT => $studentQuery->whereNotNull('students.firebase_token')
                ->when(!empty($data['bus_ids'] ?? []) && !in_array('ALL', $data['bus_ids'] ?? [], true), function ($q) use ($data) {
                    $q->whereIn('students.bus_id', $data['bus_ids']);
                })
                ->whereNotNull('students.bus_id')
                ->get(),
        };
    }
}
