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
use NASANICORE\Traits\TraitAttr;
use NASANICORE\DatabaseCore\Eloquent\SoftDeletes;

class StaticModel extends Model
{
    use HasFactory, TraitAttr, SoftDeletes;
    protected $guarded = [];
    protected $table = 'static';
    protected $casts = [
        'options2' => 'json',
    ];
    public function getGallery(): \NASANICORE\DatabaseCore\Eloquent\Relations\HasMany
    {
        return $this->hasMany(GalleryModel::class, 'id_parent', 'id',)
            ->select(['*'])
            ->where('com', 'static')
            ->where('type_parent', 'gioi-thieu')
            ->whereRaw("FIND_IN_SET('hienthi', status)")
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc');
    }
}
