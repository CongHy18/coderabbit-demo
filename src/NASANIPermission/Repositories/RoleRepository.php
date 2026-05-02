<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANIPermission\Repositories;
use NASANIPermission\Models\Role;

class RoleRepository extends Repository
{
    /**
     * @var Role
     */
    protected $model;

    public function __construct()
    {
        $this->model = new Role();
    }

    public function grant($permission)
    {
        $this->fetchSet();
        $this->getModel()->permissions()->attach($permission);
        return $this->getModel();
    }

    public function assignRoleTo($user)
    {
        $this->fetchSet();
        $this->getModel()->users()->attach($user);
        return $this->getModel();
    }

    public function terminateToUser($user)
    {
        $this->fetchSet();
        $this->getModel()->users()->detach($user);
        return $this->getModel();
    }

    public function terminateToPermission($permission)
    {
        $this->fetchSet();
        $this->getModel()->permissions()->detach($permission);
        return $this->getModel();
    }
}