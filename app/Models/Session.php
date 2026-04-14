<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Session extends Model
{
    use HasFactory,SoftDeletes;
    // public $timestamps = false;

    public function sessionAssignSchool()
    {
        return $this->hasMany(SessionAssignSchool::class, 'session_id');
    }
}
