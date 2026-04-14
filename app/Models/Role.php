<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use HasFactory,SoftDeletes;
    
    protected $dates = ['deleted_at'];

    public function user()
    {
        return $this->hasMany(User::class);
    }

    // public function permissions()
    // {
    //     return $this->belongsToMany(Permission::class, 'role_permissions');
    // }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')->withPivot('school_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles')->withPivot('school_id');
    }
}
