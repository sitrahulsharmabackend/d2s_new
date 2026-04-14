<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CollectionFormalFeesAmountStudent extends Model
{
    use HasFactory,SoftDeletes;

    public static $TRANSACTION_PREFIX = 'FEESREC';
    public static $PAYMENT_MODE = [1 => 'Cash', 2 => 'Cheque', 3 => 'UPI', 4 => 'Online Transfer', 5 => 'Card Payment'];

    protected $fillable = [
        'student_id',
        'school_id',
        // 'class_id',
        // 'session_id',
        // 'section_id',
        'fees_id',
        'status',
        'amount',

        'discount',
        'description',

        'created_by',
        'updated_by',
    ];


    function collectionFeesInstallmentStudent()
    {
        return $this->hasMany(CollectionFeesInstallmentStudent::class,'collection_fees_id');
    }

    public function student()
    {
        return $this->belongsTo(StudentEnvelope::class,'student_id');
    }

    public function fees_type()
    {
        return $this->belongsTo(FeesType::class,'fees_id');
    }

}
