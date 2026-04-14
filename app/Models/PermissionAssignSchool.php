<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PermissionAssignSchool extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = [
        'school_id',
        'permission_id',
        'created_by',
        'updated_by',
        'status'
    ];
    // public $timestamps = false;
}
