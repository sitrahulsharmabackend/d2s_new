<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SetFeesInstallmentClass extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'set_fees_amount_classes_id',
        'installment_id',
        'school_id',
        'amount',
        'created_by',
        'updated_by',
        'status'
    ];

}
