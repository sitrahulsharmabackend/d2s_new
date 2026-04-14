<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassAssignSchool extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id',
        'class_id',
        'pattern',
        'created_by',
        'updated_by',
        'status'
    ];

    // public $timestamps = false;
    public function classes()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function sectionAssignSchools()
    {
        return $this->hasMany(SectionAssignSchool::class, 'class_id', 'id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function studentEnvelopes($withTrashed = false)
    {
        $query =  $this->hasMany(
            StudentEnvelope::class,
            'class_id',
            'class_id'
        )->where(
            'student_envelopes.school_id',
            session('school_id')
        )->where(
            'student_envelopes.session_id',
            session('session_id')
        );

         if ($withTrashed) {
        $query->withTrashed();
    }
    return $query;
    }
}
