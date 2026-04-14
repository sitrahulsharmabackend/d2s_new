<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SchoolDirection extends Model
{

    protected $fillable = [
        'school_id',
        'school_name',
        'address',
        'latitude',
        'longitude',
        'phone',
        'status',
        'type',
        'created_by',
        'updated_by'
    ];

    protected static function boot()
    {
        parent::boot();

        // When creating record
        static::creating(function ($model) {

            if (Auth::check()) {

                $model->created_by = Auth::user()->id;
                $model->updated_by = Auth::user()->id;

                if (empty($model->school_id)) {
                    $model->school_id = getSchoolId() ?? null;
                }

            }

        });

        // When updating record
        static::updating(function ($model) {

            if (Auth::check()) {
                $model->updated_by = Auth::user()->id;
            }

        });
    }

}