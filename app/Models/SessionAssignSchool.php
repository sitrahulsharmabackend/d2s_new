<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SessionAssignSchool extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = [
        'school_id',
        'session_id',
        'created_by',
        'updated_by',
        'status'
    ];
    // public $timestamps = false;
    public function sessions()
    {
        return $this->belongsTo(Session::class, 'session_id');
    }
}
