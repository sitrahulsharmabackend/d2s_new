<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SetFeesAmountClass extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'school_id',
        'class_id',
        'session_id',
        'section_id',
        'fees_id',
        'status',
        'locked',
        'amount',
        'created_by',
        'updated_by',
    ];

    public function setFeesInstallmentClass()
    {
        return $this->hasMany(SetFeesInstallmentClass::class,'set_fees_amount_classes_id');
    }
}
