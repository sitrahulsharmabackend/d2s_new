<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SchoolInfo extends Model
{
    protected $table = 'school_infos';

    protected $fillable = [
        'school_id',
        'type',
        'content',
        'status',
        'created_by',
        'updated_by'
    ];

    protected static function boot()
    {
        parent::boot();

        // When record created
        static::creating(function ($model) {

            if (Auth::check()) {
                $model->created_by = Auth::user()->id;
                $model->updated_by = Auth::user()->id;
            }

        });

        // When record updated
        static::updating(function ($model) {

            if (Auth::check()) {
                $model->updated_by = Auth::user()->id;
            }

        });
    }
}