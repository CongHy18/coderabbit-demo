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

class NewsListModel extends Model
{
    use HasFactory,TraitAttr,SoftDeletes;
    protected $guarded = [];
    protected $table = 'news_list';
    public function getItems($select = ['*'])
    {
        return $this->hasMany(NewsModel::class,'id_list')
            ->select($select)
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'desc')
            ->orderBy('id', 'desc');
    }
    public function getCategoryCats(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(NewsCatModel::class,'id_list');
    }
    public function getCategoryItems(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(NewsItemModel::class,'id_list');
    }
    public function getCategorySubs(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(NewsSubModel::class,'id_list');
    }
    protected static function booted()
    {
        static::deleting(function ($newsList) {
            $newsList->deleteSlug()->forceDelete();
            $newsList->getPhotos()->forceDelete();
        });
    }
}