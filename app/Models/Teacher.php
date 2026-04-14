<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasFactory,SoftDeletes;
    // public $timestamps = false;

    protected $appends = ['image_url','full_name'];

    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function subjectTeacher()
    {
        return $this->hasMany(SubjectTeacher::class, 'teacher_id');
    }

    public function users()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }   

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getImageUrlAttribute()
    {
        return defaultImageFull();
    }



    public function school()
    {
        return $this->belongsTo(School::class, 'school_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }


    public function class_assign_teacher()
    {
        return $this->hasMany(ClassAssignTeacher::class, 'teacher_id');
    }




}
