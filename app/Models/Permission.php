<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permission extends Model
{
    use HasFactory;
    public $timestamps = false;


    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions')->withPivot('school_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_permissions')->withPivot('school_id');
    }
}
