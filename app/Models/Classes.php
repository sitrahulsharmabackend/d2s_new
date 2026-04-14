<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Classes extends Model
{
    use HasFactory,SoftDeletes;
    // public $timestamps = false;

    public function classAssignSchool()
    {
        return $this->hasMany(ClassAssignSchool::class, 'class_id');
    }

}
