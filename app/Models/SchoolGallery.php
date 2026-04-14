<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolGallery extends Model
{
    protected $table = 'school_gallery';

    // public $appends = ['ImageUrl'];

    protected $fillable = [
        'school_id',
        'uploaded_by',
        'title',
        'image',
        'path',
    ];

     protected static function boot()
    {
        parent::boot();

        // When creating
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->uploaded_by = auth()->user()->id;
            }
        });

        // When updating
        static::updating(function ($model) {
            if (auth()->check()) {
                $model->uploaded_by = auth()->user()->id;
            }
        });
    }
    
    // public function getImageUrlAttribute()
    // {
    //     return asset($this->path);
    // }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class,'uploaded_by','id');
    }
}