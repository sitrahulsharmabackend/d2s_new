<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamAssignSchool extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'school_id',
        'exam_id',
        'created_by',
        'updated_by',
        'status'
    ];
    // public $timestamps = false;
    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }





}
