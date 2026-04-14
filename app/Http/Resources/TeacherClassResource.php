<?php

namespace App\Http\Resources;

use App\Models\{Attendance, Homework, SubjectTeacher,Timetable};
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

class TeacherClassResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $append = [];
        if (request('type')) {
            $type = request('filter');
            $attendance_date = request('date') ?? now();
            $school_id = request('request_school_id');
            if ($type == 'attendance') {
                $is_attendance = Attendance::whereDate('attendance_date', $attendance_date)
                    ->where('class_id', $this->class_id)
                    ->where('section_id', $this->section_id)
                    ->where('school_id', $school_id)
                    ->exists();
                $append['is_update'] = $is_attendance;
            }
            if ($type == 'homework') {
                $is_homework = Homework::whereDate('homework_date', $attendance_date)
                    ->where('class_id', $this->class_id)
                    ->where('section_id', $this->section_id)
                    ->where('school_id', $school_id)
                    ->exists();
                $append['is_update'] = $is_homework;
            }

            if ($type == 'timetable') {
                $is_timetable = Timetable::whereDate('day', \Carbon\Carbon::parse($attendance_date)->format('l'))
                    ->where('class_id', $this->class_id)
                    ->where('section_id', $this->section_id)
                    ->where('school_id', $school_id)
                    ->exists();
                $append['is_update'] = $is_timetable;
            }

            if ($type == 'subject_teacher') {
                $is_homework = SubjectTeacher::where('class_id', $this->class_id)
                    ->where('section', $this->section_id)
                    ->where('school_id', $school_id)
                    ->exists();
                $append['is_update'] = $is_homework;
            }
        }
        return [
            'id' => encrypt_string($this->class_id . '_' . $this->section_id),
            'class_id' => $this->class_id,
            'section_id' => $this->section_id,
            'class_name' => $this->section_name ? "$this->class_name ($this->section_name)" : $this->class_name,
            ...$append
            // 'section_name' => $this->section_name,
        ];
    }
}
