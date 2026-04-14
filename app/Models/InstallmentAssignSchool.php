<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstallmentAssignSchool extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'school_id',
        'installment_id',
        'created_by',
        'updated_by',
        'status'
    ];
    // public $timestamps = false;
    public function installment()
    {
        return $this->belongsTo(Installment::class, 'installment_id');
    }
}
