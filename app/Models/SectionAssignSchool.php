<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SectionAssignSchool extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = [
        'school_id',
        'class_id',
        'name',
        'section_id',
        'created_by',
        'updated_by',
        'status'
    ];
    // public $timestamps = false;

    public function classAssign()
    {
        return $this->belongsTo(ClassAssignSchool::class, 'school_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id','id');
    }


    public function classes()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function classAssignSchool()
    {
        return $this->belongsTo(ClassAssignSchool::class, 'class_id', 'id');
    }
}
