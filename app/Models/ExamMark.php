<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
class ExamMark extends Model
{
    use HasFactory;

    // Define the primary key for the model
    protected $primaryKey = 'id';

    // Disable timestamps if not needed
    public $timestamps = false;

    // Define fillable fields to allow mass assignment
    protected $fillable = [
        'exam_id',
        'school_id',
        'session_id',
        'student_id',
        'subject_id',
        'marks',
        'class_id',
        'section_id',
        'section_id',
        'type',
        'exam_type',
        'created_by',
        'updated_by',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id', 'id');
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'school_id');
    }

    public function session()
    {
        return $this->belongsTo(Session::class, 'session_id');
    }

     public function scopeWithMaxMarks(Builder $query)
    {
        return $query->addSelect([
            'max_marks' => ExamMaxMark::select('max_marks')
                ->whereColumn('exam_max_marks.exam_id', 'exam_marks.exam_id')
                ->whereColumn('exam_max_marks.exam_type', 'exam_marks.exam_type')
                ->whereColumn('exam_max_marks.subject_id', 'exam_marks.subject_id')
                ->whereColumn('exam_max_marks.session_id', 'exam_marks.session_id')
                ->whereColumn('exam_max_marks.class_id', 'exam_marks.class_id')
                ->whereColumn('exam_max_marks.section_id', 'exam_marks.section_id')
                ->limit(1) // ensures only one record
        ]);
    }

    // public function scopeWithMaxMarks($query)
    // {
    //     return $query
    //         ->leftJoin('exam_max_marks', function ($join) {
    //             $join
    //                 ->on('exam_max_marks.exam_id', '=', 'exam_marks.exam_id')
    //                 ->on('exam_max_marks.subject_id', '=', 'exam_marks.subject_id')
    //                 ->on('exam_max_marks.session_id', '=', 'exam_marks.session_id')
    //                 ->on('exam_max_marks.class_id', '=', 'exam_marks.class_id')
    //                 ->on('exam_max_marks.section_id', '=', 'exam_marks.section_id');
    //         })
    //         ->addSelect([
    //             'exam_max_marks.max_marks as max_marks'
    //         ]);
    // }


}
