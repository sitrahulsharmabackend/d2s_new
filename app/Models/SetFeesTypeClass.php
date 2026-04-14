<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SetFeesTypeClass extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'school_id',
        'fees_type_assign_school_id',
        'class_id',
        'section_id',
        'type_of_fees_type',
        'locked',
        'created_by',
        'updated_by',
        'status'
    ];

    public function classAssignSection()
    {
        return $this->belongsTo(SectionAssignSchool::class, 'section_id');
    }

    public function classAssignSchool()
    {
        return $this->belongsTo(ClassAssignSchool::class, 'class_id');
    }


    public function section()
    {
        return $this->belongsTo(SectionAssignSchool::class, 'section_id');
    }
    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function feesTypeAssignSchool(){
        return $this->belongsTo(FeesTypeAssignSchool::class, 'fees_type_assign_school_id');

    }

    public function feesTypeAssignSchools(){
        return $this->belongsTo(FeesTypeAssignSchool::class, 'fees_type_assign_school_id','fees_type_id');
    }

    public function feestype(){
        return $this->belongsTo(FeesType::class, 'fees_type_assign_school_id');

    }

}
