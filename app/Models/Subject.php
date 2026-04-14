<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use HasFactory,SoftDeletes;
    // public $timestamps = false;

    public function subjectAssignSchool()
    {
        return $this->hasMany(SubjectAssignSchool::class, 'subject_id');
    }
}
