<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectTeacher extends Model
{
    protected $fillable = [
        'school_id',
        'class_id',
        'section',
        'subject_id',
        'teacher_id'
    ];

    // Relations
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function subject()
    {
        return $this->belongsTo(SubjectAssignSchool::class,'subject_id','subject_id');
    }

    public function class()
    {
        return $this->belongsTo(ClassAssignSchool::class, 'class_id', 'class_id');
    }
}