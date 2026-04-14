<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;

class ExamMarksheetExport implements FromArray, WithHeadings, WithEvents
{
    protected $students;
    protected $subjects;
    protected $assignedStudentMarks;
    protected $assignMaxMarks;
    protected $schoolName;
    protected $className;
    protected $examName;

    public function __construct($students, $subjects, $assignedStudentMarks, $assignMaxMarks, $schoolName, $className, $examName)
    {
        $this->students = $students;
        $this->subjects = $subjects;
        $this->assignedStudentMarks = $assignedStudentMarks;
        $this->assignMaxMarks = $assignMaxMarks;
        $this->schoolName = $schoolName;
        $this->className = $className;
        $this->examName = $examName;
    }

    public function headings(): array
    {
        $headings = ['Roll No', 'Name', 'Father Name'];

        foreach ($this->subjects as $subject) {
            $headings[] = $subject->display_name;
        }

        return $headings;
    }

    public function array(): array
    {
        $data = [];

        foreach ($this->students as $student) {
            $row = [
                $student->roll_no,
                $student->name,
                $student->father_name,
            ];

            foreach ($this->subjects as $subject) {
                $key = $subject->subject_id . '_' . $subject->exam_type . '_' . $student->id;

                $marks = $this->assignedStudentMarks[$key]->marks ?? 0;
                $row[] = $marks;  // Empty marks for entry
            }

            $data[] = $row;
        }

        return $data;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $title = $this->schoolName . ' (' . $this->className . ') (' . $this->examName . ')';

                // Total columns = 3 fixed + subjects count
                $totalColumns = 3 + count($this->subjects);

                // Convert number to Excel column (1 => A, 2 => B, 27 => AA, etc.)
                $lastColumn = $this->numberToColumn($totalColumns);

                // Insert 2 rows on top
                $event->sheet->insertNewRowBefore(1);

                // Merge dynamically
                $event->sheet->mergeCells('A1:' . $lastColumn . '1');
                $event->sheet->setCellValue('A1', $title);

                // Style
                $event->sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $event->sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

                $event
                    ->sheet
                    ->getStyle('A2:' . $lastColumn . '2')
                    ->getFont()
                    ->setBold(true);
            }
        ];
    }

    /**
     * Convert numeric index to Excel column string
     * 1 => A, 2 => B, ..., 27 => AA, etc.
     */
    protected function numberToColumn($number)
    {
        $column = '';
        while ($number > 0) {
            $mod = ($number - 1) % 26;
            $column = chr(65 + $mod) . $column;
            $number = (int) (($number - $mod) / 26);
        }
        return $column;
    }
}
