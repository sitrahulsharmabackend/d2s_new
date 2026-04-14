<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $dates = ['deleted_at'];

    public function school()
    {
        return $this->hasOne(School::class, 'user_id');
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    // public function role()
    // {
    //     return $this->belongsTo(Role::class);
    // }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles')->withPivot('school_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id','id');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'user_permissions')->withPivot('school_id');
    }

    public function permissionsSchool()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')->withPivot('school_id');
    }

    public function schools()
    {
        return $this->belongsToMany(School::class, 'user_roles')->withPivot('role_id');
    }

    public function hasRole($role)
    {
        return $this->role()->where('name', $role)->exists();
    }

    public function getIsAdminAttribute()
    {
        return $this->role_id === 1;
    }

    public function hasPermissionOld($permission, $schoolId = null)
    {
        return true;

        if (!$permission) {
            return true;
        }
        // Check direct permissions
        if (optional(auth()->user())->role_id == 2) {
            $hasDirectPermission = $this
                ->permissionsSchool()
                ->where('permissions.id', $permission)
                ->where('role_permissions.user_id', $schoolId)
                ->exists();
        } else {
            $hasDirectPermission = $this
                ->permissions()
                ->where('permissions.id', $permission)
                ->where('user_permissions.user_id', $schoolId)
                ->exists();
        }

        // dd($hasDirectPermission);die;
        // Check permissions through roles
        $hasRolePermission = $this
            ->roles()
            ->where('user_roles.school_id', $schoolId)
            ->whereHas('permissions', function ($query) use ($permission, $schoolId) {
                $query
                    ->where('permissions.id', $permission)
                    ->where('role_permissions.user_id', $schoolId);
            })
            ->exists();
        return $hasDirectPermission || $hasRolePermission;
    }

    public function hasPermission($permission)
    {
        $flag = true;
        if ($permission && optional(auth()->user())->role_id == 2) {
            $role = Role::find(2);
            if ($role) {
                $id = Auth()->user()->id;
                $flag = $role->permissions()->where('role_permissions.user_id', $id)->where('permission_id', $permission)->exists();
            }
        }
        return $flag;
    }

    public function hasPermissionTo($permissionName)
    {
        $permissionName = trim($permissionName, '"\'');

        $permission = Permission::where('name', $permissionName)->first();

        if (!$permission) {
            return false;
        }

        if ($this->role_id == 2) {
            $role = Role::find(2);
            if ($role) {
                return $role
                    ->permissions()
                    ->where('role_permissions.user_id', $this->id)
                    ->where('permission_id', $permission->id)
                    ->exists();
            }
        }

        return false;
    }

    public function getAuthIdentifierName()
    {
        // switch ($this->role_id) {
        //     case 4:
        //         return 'user_name';
        //     default:
        return 'email';
        // }
    }

    public function getAuthIdentifier()
    {
        // switch ($this->role_id) {
        //     case 4:
        //         return $this->teacher->em;
        //     default:
        return $this->email;
        // }
    }

    // In User model

    // In User model
    public function updatePassword(): string
    {
        $prefix = substr($this->email, 0, 4);
        // $digits = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        $digits = now()->format('Y');
        $password = $prefix . $digits;

        $this->password = bcrypt($password);
        $this->save();

        return $password;
    }
}
