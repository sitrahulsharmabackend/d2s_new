<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class StaffPermission extends Model
{
    protected $fillable = [
        'school_id',
        'staff_id',
        'type',
        'page',
        'access',
        'class_id',
        'other'
    ];

    protected $casts = [
        'access' => 'array',
        'class_id' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {

            if(Auth::check()){
                $model->created_by = Auth::user()->id;
                $model->updated_by = Auth::user()->id;
                $model->school_id = getSessionId();
            }

        });

        static::updating(function ($model) {

            if(Auth::check()){
                $model->updated_by = Auth::user()->id;
            }

        });
    }
}