<?php

namespace App\Http\Requests\School;

use App\Enums\ExamAllType;
use App\Models\ExamSchedule;
use App\Models\Subject;
use App\Models\SubjectAssignClass;
use Illuminate\Foundation\Http\FormRequest;

class StoreExamScheduleRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $this->prepareForValidation();

        return [
            'exam_id' => 'required|exists:exams,id',
            'exam_date' => 'required|date|after_or_equal:today',
            'time_from' => 'required',
            'time_to' => 'required|after:time_from',
            'subject_id' => 'required|array',
            'subject_id.*' => 'required|exists:subjects,id',
            'exam_type' => 'required|array',
            'exam_type.*' => 'required',

            // 'class_id' => 'required|array|min:1',
            // 'class_id.*' => 'required|array|min:1',
            // 'class_id.*.*'        => 'required',
            // 'class_id' => 'required|array',  // request me class_section format
            // 'class_id.*.*' => 'string',
            // 'class_id.*' => 'required|array|min:1',
        ];
    }

    public function messages()
    {
        return [
            'exam_id.required' => 'Exam is required.',
            'exam_date.after_or_equal' => 'Exam date cannot be in the past.',
            'time_to.after' => 'End time must be greater than start time.',
            'subject_id.required' => 'Subject is required.',
            'class_id.required' => 'At least one class must be selected.',
        ];
    }

    protected function prepareForValidation()
    {
        $class_id = $this->input('class_id', []);

        foreach ($class_id as $i => $value) {
            $class_id[$i] = is_array($value) ? $value : [$value];
        }

        $this->merge([
            'class_id' => $class_id,
        ]);
    }

    /**
     * 🔥 Custom Validation: Prevent duplicate class_section in same date & time
     */
    public function withValidator($validator)
    {
        $this->prepareForValidation();

        $validator->after(function ($validator) {
            $this->checkForTimeConflicts(
                $validator,
                $this->class_id ?? [],
                $this->exam_date,
                $this->time_from,
                $this->time_to,
                session('school_id'),
                $this->subject_id ?? [],
                $this->exam_type ?? []
            );
        });
    }

    public function checkForTimeConflicts(
        $validator,
        $classSections,
        $date,
        $from,
        $to,
        $school_id,
        $subjects,
        $examTypes
    ) {
        $flatClassSections = [];

        $subjectNames = Subject::whereIn('id', $subjects)
            ->pluck('name', 'id'); // [id => name]

        foreach ($subjects as $i => $subject_id) {

            $classSectionArray = $classSections[$i] ?? [];
            $subjectName = $subjectNames[$subject_id] ?? "Subject #$subject_id";

            if (empty($classSectionArray)) {
                $validator->errors()->add(
                    "class_id.$i",
                    "For Subject **{$subjectName}**, at least one class must be selected."
                );

                continue;
            }

            foreach ($classSectionArray as $index => $combined) {

                // ✅ Safe explode
                $parts = explode('_', $combined);
                if (count($parts) !== 2) {
                    $validator->errors()->add(
                        "class_id.$i.$index",
                        'Invalid class format.'
                    );

                    continue;
                }

                [$classId, $sectionId] = $parts;

                // ✅ Duplicate class-section in same request
                if (in_array($combined, $flatClassSections)) {
                    $className = getSchoolByClassSectionName($classId, $sectionId);
                    $validator->errors()->add(
                        "class_id.$i.$index",
                        "For Subject **{$subjectName}**, Duplicate class **{$className}** selected."
                    );

                    continue;
                }
                $flatClassSections[] = $combined;

                $examType = (int) ($examTypes[$i] ?? 0);

                $mappedExamType = match (true) {
                    $examType === 1 => 1,
                    in_array($examType, [2, 3]) => 2,
                    in_array($examType, [4, 5]) => 3,
                    default => 0,
                };

                $session_id = session('session_id');

                // ✅ Subject assigned to class check
                $assigned = SubjectAssignClass::where('school_id', $school_id)
                    ->where('subject_id', $subject_id)
                    ->where('class_id', $classId);

                if (! $assigned->exists()) {
                    $className = getSchoolByClassSectionName($classId, $sectionId);

                    $validator->errors()->add(
                        "class_id.$i.$index",
                        "For Class **{$className}**, Subject : **{$subjectName}** is not assigned to this class."
                    );

                    continue;
                }

                $assigned = $assigned->first();
                $assigned_exam_type = $assigned->exam_type ?? 0;

                $assigned_exam_type = (int) ($assigned->exam_type ?? 0);

                if ($assigned_exam_type !== $mappedExamType) {
                    $className = getSchoolByClassSectionName($classId, $sectionId);
                    $subjectName = $subjectName;

                    $validator->errors()->add(
                        "class_id.$i.$index",

                        "For subject **{$subjectName}**, this exam type is not allowed for class **{$className}**."
                    );

                    continue;
                }

                /**
                 * ❌ RULE 1:
                 * Same day + same class + same section + same subject + same exam type
                 */
                $sameTypeExists = ExamSchedule::query()
                    ->join(
                        'exam_schedule_subjects',
                        'exam_schedule_subjects.exam_schedule_id',
                        '=',
                        'exam_schedules.id'
                    )
                    ->where('exam_schedules.exam_date', $date)
                    ->where('exam_schedules.school_id', $school_id)
                    ->where('exam_schedules.session_id', $session_id)
                    ->where('exam_schedule_subjects.class_id', $classId)
                    ->where('exam_schedule_subjects.section_id', $sectionId)
                    ->where('exam_schedule_subjects.subject_id', $subject_id)
                    ->where('exam_schedule_subjects.exam_type', $examType)
                    ->exists();

                if ($sameTypeExists) {
                    $className = getSchoolByClassSectionName($classId, $sectionId);
                    $examTypeName = ExamAllType::nameById($examType);

                    $validator->errors()->add(
                        "class_id.$i.$index",
                        "For subject **{$subjectName}**, an exam of this type ({$examTypeName}) is already scheduled today for class **{$className}**."
                    );

                    continue;
                }

                /**
                 * ❌ RULE 2:
                 * Same class + section + overlapping time (any subject/type)
                 */
                $timeConflict = ExamSchedule::query()
                    ->join(
                        'exam_schedule_subjects',
                        'exam_schedule_subjects.exam_schedule_id',
                        '=',
                        'exam_schedules.id'
                    )
                    ->where('exam_schedules.exam_date', $date)
                    ->where('exam_schedules.school_id', $school_id)
                    ->where('exam_schedules.session_id', $session_id)
                    ->where('exam_schedule_subjects.class_id', $classId)
                    ->where('exam_schedule_subjects.section_id', $sectionId)
                    ->where(function ($query) use ($from, $to) {
                        $query
                            ->whereBetween('exam_schedules.time_from', [$from, $to])
                            ->orWhereBetween('exam_schedules.time_to', [$from, $to])
                            ->orWhere(function ($q) use ($from, $to) {
                                $q->where('exam_schedules.time_from', '<=', $from)
                                    ->where('exam_schedules.time_to', '>=', $to);
                            });
                    })
                    ->exists();

                if ($timeConflict) {
                    $className = getSchoolByClassSectionName($classId, $sectionId);
                    $validator->errors()->add(
                        "class_id.$i.$index",
                        "For subject **{$subjectName}**, class **{$className}** already has an exam scheduled in this time slot."
                    );
                    continue;
                }

            }
        }
    }
}
