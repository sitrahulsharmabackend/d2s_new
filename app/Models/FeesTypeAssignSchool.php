<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeesTypeAssignSchool extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'school_id',
        'fees_type_id',
        'created_by',
        'updated_by',
        'status'
    ];
    // public $timestamps = false;
    public function feestype()
    {
        return $this->belongsTo(FeesType::class, 'fees_type_id');
    }


    public function setFeesTypeClasses()
{
    return $this->hasMany(SetFeesTypeClass::class, 'fees_type_assign_school_id', 'fees_type_id')
                ->where('school_id', $this->school_id);
}




}
