<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubjectAssignSchool extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = [
        'school_id',
        'subject_id',
        'created_by',
        'updated_by',
        'status'
    ];
    // public $timestamps = false;
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
}
