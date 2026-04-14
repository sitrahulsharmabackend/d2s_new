<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentDocument extends Model
{
    use HasFactory;
    public $timestamps = false;


    public function school()
    {
        return $this->hasMany(School::class, 'school_id');
    }


    public function students()
    {
        return $this->hasMany(Student::class, 'student_id');
    }
}
