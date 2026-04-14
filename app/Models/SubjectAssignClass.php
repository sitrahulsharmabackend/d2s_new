<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubjectAssignClass extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id',
        'subject_id',
        'class_id',
        'section_id',
        'type',
        'exam_type',
        'created_by',
        'updated_by',
        'status',
    ];

    protected static function booted()
    {
        if (session('school_id')) {
            static::addGlobalScope('school', function (Builder $builder) {
                $builder->where('subject_assign_classes.school_id', session('school_id'));
            });
        }
    }

    // public $timestamps = false;
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');  // classes table
    }
}
