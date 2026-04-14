<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SetFeesAmountStudent extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'student_id',
        'school_id',
        // 'class_id',
        // 'session_id',
        // 'section_id',
        'fees_id',
        'status',
        'locked',
        'amount',
        'created_by',
        'updated_by',
        'class_amount',
        'discount_percentage',
        'discount_amount',
        'discount',
        'late_fees_amount',
        'fee_date',
    ];

    public function setFeesInstallmentStudent()
    {
        return $this->hasMany(SetFeesInstallmentStudent::class,'set_fees_amount_student_id');
    }
}
