<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use HasFactory,SoftDeletes;
    // public $timestamps = false;

    public function examassignSchool()
    {
        return $this->hasMany(ExamAssignSchool::class, 'exam_id');
    }

    public function ExamSchedule()
    {
        return $this->hasMany(ExamSchedule::class, 'exam_id');
    }
}
