<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamScheduleSubject extends Model
{
    use HasFactory;


    // Define the primary key for the model
    protected $primaryKey = 'id';

    // Disable timestamps if not needed
    public $timestamps = false;

    // Define fillable fields to allow mass assignment
    protected $fillable = [
        'exam_schedule_id',
        'class_id',
        'exam_type',
        'section_id',
        'subject_id',
        'status',
        'created_by',
        'updated_by',
    ];

    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function section()
    {
        return $this->belongsTo(SectionAssignSchool::class, 'section_id','id');
    }

     public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
}
