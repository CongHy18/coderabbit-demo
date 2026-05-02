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

class NewsCatModel extends Model
{
    use HasFactory,TraitAttr,SoftDeletes;
    protected $guarded = [];
    protected $table = 'news_cat';
    public function getItems($select = ['*'])
    {
        return $this->hasMany(NewsModel::class,'id_cat')
            ->select($select)
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'desc')
            ->orderBy('id', 'desc');
    }
    public function getCategoryList(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(NewsListModel::class,'id_list','id');
    }
    public function getCategoryItems(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(NewsItemModel::class,'id_cat');
    }
    public function getCategorySubs(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(NewsSubModel::class,'id_cat');
    }
    protected static function booted()
    {
        static::deleting(function ($newsCat) {
            $newsCat->deleteSlug()->forceDelete();
            $newsCat->getPhotos()->forceDelete();
        });
    }
}