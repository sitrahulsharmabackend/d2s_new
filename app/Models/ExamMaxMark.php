<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamMaxMark extends Model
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
        'subject_id',
        'max_marks',
        'exam_type',
        'class_id',
        'section_id',
        // 'section_id',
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
}
