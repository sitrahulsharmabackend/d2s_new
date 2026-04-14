<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Timetable extends Model
{
    protected $table = 'timetables';

    protected $fillable = [
        'school_id',
        'class_id',
        'section_id',
        'subject_id',
        'day',
        'from_time',
        'to_time',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'from_time' => 'datetime:H:i',
        'to_time'   => 'datetime:H:i',
    ];

    /*
    |--------------------------------------------------------------------------
    | Boot Method
    |--------------------------------------------------------------------------
    */

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->created_by = Auth::user()->id;
                $model->updated_by = Auth::user()->id;
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::user()->id;
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function class()
    {
        return $this->belongsTo(ClassAssignSchool::class, 'class_id','class_id');
    }

    public function section()
    {
        return $this->belongsTo(SectionAssignSchool::class,'section_id');
    }

    public function subject()
    {
        return $this->belongsTo(SubjectAssignSchool::class,'subject_id','subject_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}