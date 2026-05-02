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

class NewsModel extends Model
{
    use HasFactory, TraitAttr, SoftDeletes;
    protected $guarded = [];
    protected $table = 'news';
    protected $dates = ['deleted_at'];
    protected $casts = [
        'options2' => 'json',
    ];
    public function getCategoryList(): \NASANICORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(NewsListModel::class, 'id_list', 'id');
    }
    public function getCategoryCat(): \NASANICORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(NewsCatModel::class, 'id_cat', 'id');
    }
    public function getCategoryItem(): \NASANICORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(NewsItemModel::class, 'id_item', 'id');
    }
    public function getCategorySub(): \NASANICORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(NewsSubModel::class, 'id_sub', 'id');
    }
    public function tags(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(TagsModel::class, 'news_tags', 'id_parent', 'id_tags');
    }

    public function newsTags(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(NewsTagsModel::class, 'id_parent');
    }
    public function getGallery(): \NASANICORE\DatabaseCore\Eloquent\Relations\HasMany
    {
        return $this->hasMany(GalleryModel::class, 'id_parent', 'id')
            ->select(['id', 'id_parent', 'name', 'photo', 'status', 'type', 'com'])
            ->where('com', 'news')
            ->whereRaw("FIND_IN_SET('hienthi', status)")
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc');
    }
    protected static function booted()
    {
        static::deleting(function ($news) {
            $news->newsTags()->forceDelete();
            $news->deleteSlug()->forceDelete();
            $news->getPhotos()->forceDelete();
        });
    }
}
