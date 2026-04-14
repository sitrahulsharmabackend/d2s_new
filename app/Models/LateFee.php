<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LateFee extends Model
{
    use HasFactory;

    protected static function booted()
{
    static::creating(function ($model) {
        $model->created_by = authUserId() ?? 1;
    });

    static::updating(function ($model) {
        $model->updated_by =authUserId() ?? 1;
    });
}


    // public $timestamps = false;
    protected $fillable = [
        'class_id', 'installment_id', 'school_id', 'session_id', 'due_date', 'late_fee','section_id','created_by','updated_by'
    ];
}
