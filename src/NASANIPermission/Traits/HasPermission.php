<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANIPermission\Traits;

use NASANIPermission\Models\Permission;
use NASANIPermission\Models\Role;

trait HasPermission
{
    public function roles()
    {
        return $this->belongsToMany(Role::class,'user_has_roles','user_id','role_id');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class,'role_has_permissions');
    }
    public function hasRole($roleName)
    {
        return $this->roles->contains(function ($role) use ($roleName) {
            return $role->name == $roleName;
        });
    }
    public function ableTo($permissionName)
    {
        $rolePermissions = $this->roles->map(function ($role) {
            return $role->permissions;
        })->flatten();
        $permissions = $this->permissions->merge($rolePermissions);
        return $permissions->contains(function ($permission) use ($permissionName) {
            return $permission->name == $permissionName;
        });
    }
    public function allowTo($permission)
    {
        return $this->permissions()->attach($permission);
    }
    public function grantRole($role)
    {
        return $this->roles()->attach($role);
    }
    public function terminateToRole($role)
    {
        return $this->roles()->detach($role);
    }
    public function terminateToPermission($permission)
    {
        return $this->permissions()->detach($permission);
    }
}