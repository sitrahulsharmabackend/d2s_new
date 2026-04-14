<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Suvichar extends Model
{
    protected $table = 'suvichars';

    use HasFactory, SoftDeletes;


    protected $fillable = [
        'school_id',
        'text',
        'type',
        'created_by',
        'updated_by',
        'status'
    ];

      protected $appends = ['publish_date'];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

     public function getPublishDateAttribute()
    {
        // Format created_at to any format you like
        return $this->created_at ? $this->created_at->format('d-m-Y') : null;
    }
}
