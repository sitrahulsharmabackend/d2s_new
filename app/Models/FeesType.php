<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeesType extends Model
{
    use HasFactory,SoftDeletes;
    // public $timestamps = false;

    public function feestypeassignSchool()
    {
        return $this->hasMany(FeesTypeAssignSchool::class, 'fees_type_id');
    }
}
