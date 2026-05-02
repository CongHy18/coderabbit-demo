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

class TagsModel extends Model
{
    use HasFactory,TraitAttr,SoftDeletes;
    protected $guarded = [];
    protected $table = 'tags';
    public function products(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(ProductModel::class, 'product_tags', 'id_tags', 'id_parent');
    }
    public function news(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(NewsModel::class, 'news_tags', 'id_tags', 'id_parent');
    }
    protected static function booted()
    {
        static::deleting(function ($newsSub) {
            $newsSub->deleteSlug()->forceDelete();
            $newsSub->getPhotos()->forceDelete();
        });
    }
}