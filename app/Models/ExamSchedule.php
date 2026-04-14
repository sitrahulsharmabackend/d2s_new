<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamSchedule extends Model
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
        'exam_date',
        'time_from',
        'time_to',
        'status',
        'created_by',
        'updated_by',
    ];

    // Cast columns to specific types if needed (e.g., dates, integers)
    // protected $casts = [
    //     'exam_date' => 'date',
    //     'time_from' => 'time',
    //     'time_to' => 'time',
    //     'status' => 'integer',
    //     'created_at' => 'datetime',
    //     'updated_at' => 'datetime',
    // ];

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id', 'id');
    }

    public function examScheduleSubjects()
    {
        return $this->hasMany(ExamScheduleSubject::class, 'exam_schedule_id', 'id');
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
