<?php

namespace App\Imports;

use App\Models\ExamMark;
use App\Models\Student;
use App\Models\StudentEnvelope;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ExamMarksheetImport implements ToCollection
{
    protected $examId;
    protected $classId;
    protected $sectionId;
    protected $schoolId;
    protected $sessionId;
    protected $errors = [];

    public function __construct($examId, $classId, $sectionId, $schoolId, $sessionId)
    {
        $this->examId = $examId;
        $this->classId = $classId;
        $this->sectionId = $sectionId;
        $this->schoolId = $schoolId;
        $this->sessionId = $sessionId;
    }

    public function collection(Collection $rows)
    {
        // Remove title row
        $rows->shift();

        // Header row
        $headers = $rows->shift();

        // ================== LOAD VALID SUBJECTS FROM DB ==================
        $filter = [
            'exam_id' => $this->examId,
            'class_id' => $this->classId,
            'section_id' => $this->sectionId,
            'school_id' => $this->schoolId,
            'session_id' => $this->sessionId,
        ];

        $subjects = app(\App\Repositories\School\ExamScheduleRepository::class)
            ->getExamSchedules($filter, 'get_subject');

        $assignMaxMarks = app(\App\Repositories\School\ExamMaxMarksRepository::class)
            ->getMarks($filter)
            ->keyBy(fn($i) => $i->subject_id . '_' . $i->exam_type);

        $subjects = $subjects->filter(function ($s) use ($assignMaxMarks) {
            $key = $s->subject_id . '_' . $s->exam_type;
            return isset($assignMaxMarks[$key]) && $assignMaxMarks[$key]->max_marks;
        })->map(function ($s) use ($assignMaxMarks) {
            $key = $s->subject_id . '_' . $s->exam_type;
            $s->max_marks = $assignMaxMarks[$key]->max_marks;
            $s->exam_type_name = \App\Enums\ExamAllType::nameById($s->exam_type);
            return $s;
        })->values();

        // ================== BUILD ALLOWED HEADER MAP ==================
        $allowedHeaders = [];

        foreach ($subjects as $s) {
            $header = $s->subject_name . ' [' . $s->max_marks . '] [' . $s->exam_type_name . ']';

            $allowedHeaders[$header] = [
                'subject_id' => $s->subject_id,
                'exam_type' => $s->exam_type,
                'max_marks' => $s->max_marks,
                'subject_name' => $s->subject_name,
            ];
        }

        // ================== VALIDATE EXCEL HEADERS ==================
        $excelSubjectMap = [];

        foreach ($headers as $colIndex => $header) {
            if ($colIndex < 3)
                continue;  // Roll, Name, Father

            $header = trim($header);

            if (!isset($allowedHeaders[$header])) {
                $this->errors[] = "Invalid / Extra subject column in Excel: '{$header}'";
                continue;
            }

            $excelSubjectMap[$colIndex] = $allowedHeaders[$header];
        }

        // Missing subject columns?
        // if (count($excelSubjectMap) !== count($allowedHeaders)) {
        //     $this->errors[] = 'Excel subject columns do not match assigned subjects.';
        // }

        // ================== FIRST PASS: VALIDATION ==================
        foreach ($rows as $rowIndex => $row) {
            $excelRow = $rowIndex + 3;

            if (empty($row[0]))
                continue;

            $rollNo = trim($row[0]);

            $student = StudentEnvelope::where('roll_no', $rollNo)
                ->where([
                    'school_id' => $this->schoolId,
                    'session_id' => $this->sessionId,
                    'class_id' => $this->classId,
                    'section_id' => $this->sectionId,
                ])
                ->first();

            if (!$student) {
                $this->errors[] = "Row {$excelRow}: Roll No {$rollNo} not found";
                continue;
            }

            foreach ($excelSubjectMap as $colIndex => $info) {
                $cell = $row[$colIndex] ?? null;

                if ($cell === null || $cell === '')
                    continue;

                if (!is_numeric($cell)) {
                    $this->errors[] = "Row {$excelRow}: Non-numeric marks for {$info['subject_name']}";
                    continue;
                }

                if ($cell < 0) {
                    $this->errors[] = "Row {$excelRow}: Negative marks for {$info['subject_name']}";
                    continue;
                }

                if ($cell > $info['max_marks']) {
                    $this->errors[] = "Row {$excelRow}: Marks {$cell} > Max {$info['max_marks']} ({$info['subject_name']})";
                    continue;
                }
            }
        }

        // ================== STOP IF ANY ERROR ==================
        if (!empty($this->errors)) {
            throw new \Exception("IMPORT FAILED:\n" . implode("\n", $this->errors));
        }

        // ================== SECOND PASS: SAVE ==================
        DB::transaction(function () use ($rows, $excelSubjectMap) {
            foreach ($rows as $row) {
                if (empty($row[0]))
                    continue;

                $rollNo = trim($row[0]);

                $student = StudentEnvelope::where('roll_no', $rollNo)
                    ->where([
                        'school_id' => $this->schoolId,
                        'session_id' => $this->sessionId,
                        'class_id' => $this->classId,
                        'section_id' => $this->sectionId,
                    ])
                    ->first();

                foreach ($excelSubjectMap as $colIndex => $info) {
                    $marks = $row[$colIndex] ?? null;
                    if ($marks === null || $marks === '')
                        continue;

                    ExamMark::updateOrCreate(
                        [
                            'student_id' => $student->id,
                            'exam_id' => $this->examId,
                            'class_id' => $this->classId,
                            'section_id' => $this->sectionId,
                            'subject_id' => $info['subject_id'],
                            'school_id' => $this->schoolId,
                            'session_id' => $this->sessionId,
                            'type' => 1,
                            'exam_type' => $info['exam_type'],
                        ],
                        [
                            'created_by' => authUserId(),
                            'marks' => $marks,
                        ]
                    );
                }
            }
        });
    }
}
