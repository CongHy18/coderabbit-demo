<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANIPermission\Models;
use NASANICORE\DatabaseCore\Eloquent\Model;
use NASANICORE\Models\UserModel;

/**
 * @method static create(array $data)
 */
class Role extends Model
{
    protected $fillable = [
        'name',
        'numb',
        'status'
    ];
    public function users(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(UserModel::class,'user_has_roles');
    }

    public function permissions(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Permission::class,'role_has_permissions');
    }
}