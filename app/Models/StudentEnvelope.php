<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentEnvelope extends Model
{
    use HasFactory,SoftDeletes;

    public $timestamps = false;

    protected $fillable = [
        'student_id',
        'school_id',
        'session_id',
        'class_id',
        'section_id',
        'roll_no',
        'status',
        'created_by',
        'updated_by',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id','id');
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'school_id');
    }

    public function class()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function classes()
    {
        return $this->belongsTo(ClassAssignSchool::class, 'class_id','class_id');
    }

    public function section()
    {
        return $this->belongsTo(SectionAssignSchool::class, 'section_id','id');
    }

    // Assigned fees (student_fee_assignments)

    public function feeAssignments()
    {
        return $this->hasMany(SetFeesAmountStudent::class, 'student_id');
    }

    // Fee collections (payments)

    public function feeCollections()
    {
        return $this->hasMany(CollectionFeesAmountStudent::class, 'student_id');
    }

    public function formalFeeCollections()
    {
        return $this->hasMany(CollectionFormalFeesAmountStudent::class, 'student_id');
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class,'student_id','id');
    }

    /* =========================
       HELPER RELATIONS
   ========================== */

    // Fee types through assignments
    public function feeTypes()
    {
        return $this->hasManyThrough(
            FeesType::class,
            SetFeesAmountStudent::class,
            'student_id',  // FK on student_fee_assignments
            'id',  // FK on fee_types
            'id',  // Local key on students
            'fees_id'  // Local key on student_fee_assignments
        );
    }

    // Installments via assignments
    public function installments()
    {
        return $this->hasManyThrough(
            SetFeesInstallmentStudent::class,
            SetFeesAmountStudent::class,
            'student_id',
            'set_fees_amount_student_id',
            'id',
            'id'
        );
    }



    // Installments via collections
    public function installmentCollection()
    {
        return $this->hasManyThrough(
            CollectionFeesInstallmentStudent::class,
            CollectionFeesAmountStudent::class,
            'student_id',
            'collection_fees_id',
            'id',
            'id'
        );
    }
    /* =========================
        ACCESSORS (OPTIONAL)
    ========================== */

    // Total Fee
    public function getTotalFeeAttribute()
    {
        return $this->feeAssignments()->sum('amount');
    }

    // Total Paid
    public function getTotalPaidAttribute()
    {
        return $this->feeCollections()->sum('amount');
    }

    // Total Discount
    public function getTotalDiscountAttribute()
    {
        return $this->feeAssignments()->sum('discount');
    }

    // Total Due
    public function getTotalDueAttribute()
    {
        return $this->total_fee - $this->total_paid - $this->total_discount;
    }

    /* =========================
      🔥 CLASS ASSIGNED FEES
  ========================== */

    /**
     * 🔥 Student ke class me jo fees assign hui hai
     */
    // public function classFees()
    // {
    //     return $this->hasMany(SetFeesAmountClass::class, 'class_id', 'class_id')
    //         ->whereColumn('set_fees_amount_classes.school_id', $this->getTable() . '.school_id')
    //         ->whereColumn('set_fees_amount_classes.session_id', $this->getTable() . '.session_id')
    //         ->whereColumn('set_fees_amount_classes.section_id', $this->getTable() . '.section_id');
    // }
}
