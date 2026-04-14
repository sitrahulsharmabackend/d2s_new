<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SetFeesInstallmentStudent extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'set_fees_amount_student_id',
        'installment_id',
        'school_id',
        'amount',
        'created_by',
        'updated_by',
        'status'
    ];

}
