<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Homework extends Model
{
    protected $table = 'homeworks';

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id',
        'subject_id',
        'class_id',
        'section_id',
        'homework_date',
        'description',
        'created_by',
        'updated_by',
        'status'
    ];

    protected $appends = ['name'];

    // public $timestamps = false;
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function getNameAttribute()
    {
        return $this->subject ? $this->subject->name : '';
    }
}
