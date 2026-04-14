<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CollectionFeesInstallmentStudent extends Model
{
    use HasFactory;

    protected $fillable = [
        'collection_fees_id',
        'student_id',
        'installment_id',
        'school_id',

        'payment_type',
        'amount',
        'discount',
        'late_fees',
    ];


    function collectionFeesAmountStudent()
    {
        return $this->belongsTo(CollectionFeesAmountStudent::class,'collection_fees_id');
    }

}
