<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Installment extends Model
{
    use HasFactory,SoftDeletes;
    // public $timestamps = false;

    public function installmentAssignSchool()
    {
        return $this->hasMany(InstallmentAssignSchool::class, 'class_id');
    }
}
