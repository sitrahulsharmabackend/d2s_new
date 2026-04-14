<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class School extends Model
{
    use HasFactory, SoftDeletes;

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    /**
     * Toggle image URL conversion
     */
    public static bool $useImageUrl = false;

    /**
     * Default image URL
     */
    public static function defaultImage(?string $path): string
    {
         return url('images/school-default.jpg');
         // return public_path('images/school-default.jpg');
    }

    /**
     * Resolve image path to URL
     */
    protected function resolveImage(?string $path , ?string $type = ''): ?string
    {
        if (!self::$useImageUrl) {
            return $path;
        }
        if (!$path || !file_exists($path)) {
            return self::defaultImage($type);
        }


         // return public_path($path);
        return url($path);
    }

    /* ==========================
     |  Image Accessors
     |==========================*/

    public function getSchoolLogoAttribute($value)
    {
        return $this->resolveImage($value,'logo');
    }

    public function getPrincipalSignImgAttribute($value)
    {
        return $this->resolveImage($value);
    }

    public function getExamInchargeSignImgAttribute($value)
    {
        return $this->resolveImage($value);
    }

    public function getClassTeacherSignImgAttribute($value)
    {
        return $this->resolveImage($value);
    }

    public function getOtherSignImgAttribute($value)
    {
        return $this->resolveImage($value);
    }

    /* ==========================
     |  Relationships
     |==========================*/

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function permissionAssignSchool()
    {
        return $this->hasMany(PermissionAssignSchool::class, 'school_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function session()
    {
        return $this->belongsTo(SessionAssignSchool::class, 'session_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles')->withPivot('role_id');
    }
}
