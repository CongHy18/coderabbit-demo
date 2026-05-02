<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Models;

use NASANICORE\DatabaseCore\Eloquent\Factories\HasFactory;
use NASANICORE\DatabaseCore\Eloquent\Model;
use NASANICORE\DatabaseCore\Eloquent\Relations\HasMany;
use NASANICORE\DatabaseCore\Eloquent\SoftDeletes;

class PropertiesListModel extends Model
{
    use HasFactory,SoftDeletes;
    protected $guarded = [];
    protected $table = 'properties_list';

    public function getProperties(): HasMany
    {
        return $this->hasMany(PropertiesModel::class,'id_list','id');
    }

    protected static function booted()
    {
        static::deleting(function ($productpro) {
            $productpro->getProperties()->forceDelete();
        });
    }

}