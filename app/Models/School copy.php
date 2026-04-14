<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class School extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = ['deleted_at'];

    public static bool $useImageUrl = false;
    public static $defaultUrl;
    public static $baseUrl;

    public function __construct()
    {
        self::$defaultUrl = url('images/school-default.jpg');
        self::$baseUrl = url();
    }

    public function getSchoolLogoAttribute($value)
    {
        if (!self::$useImageUrl) {
            return $value;  // normal DB value
        }
        if (!$value || !file_exists(url($value))) {
            return self::$defaultUrl;
        }

        return url($value);
    }

    public function getPrincipalSignImgAttribute($value)
    {
        if (!self::$useImageUrl) {
            return $value;  // normal DB value
        }
        if (!$value || !file_exists(url($value))) {
            return self::$defaultUrl;
        }

        return url($value);
    }

    public function getExamInchargeSignImgAttribute($value)
    {

        if (!self::$useImageUrl) {
            return $value;  // normal DB value
        }
        if (!$value || !file_exists(url($value))) {
            return self::$defaultUrl;
        }

        return url($value);
    }

    public function getClassTeacherSignImgAttribute($value)
    {
        if (!self::$useImageUrl) {
            return $value;  // normal DB value
        }
        if (!$value || !file_exists(url($value))) {
            return self::$defaultUrl;
        }

        return url($value);
    }

    public function getOtherSignImgAttribute($value)
    {
        if (!self::$useImageUrl) {
            return $value;  // normal DB value
        }
        if (!$value || !file_exists(url($value))) {
            return self::$defaultUrl;
        }

        return url($value);
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    function city()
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

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles')->withPivot('role_id');
    }
}
