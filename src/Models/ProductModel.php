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
use NASANICORE\Traits\FullTextSearch;
use NASANICORE\DatabaseCore\Eloquent\SoftDeletes;
class ProductModel extends Model
{
    use HasFactory, TraitAttr, FullTextSearch, SoftDeletes;
    protected $guarded = [];
    protected $table = 'product';
    protected $searchable = [
        'namevi'
    ];
    protected $casts = [
        'options2' => 'json'
    ];
    public function getBrand(): \NASANICORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(ProductBrandModel::class, 'id_brand', 'id');
    }
    public function getNews(): \NASANICORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(NewsModel::class, 'id', 'id_parent');
    }
    public function getCategoryList(): \NASANICORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(ProductListModel::class, 'id_list', 'id');
    }
    public function getCategoryCat(): \NASANICORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(ProductCatModel::class, 'id_cat', 'id');
    }
    public function getCategoryItem(): \NASANICORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(ProductItemModel::class, 'id_item', 'id');
    }
    public function getCategorySub(): \NASANICORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(ProductSubModel::class, 'id_sub', 'id');
    }
    public function tags(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(TagsModel::class, 'product_tags', 'id_parent', 'id_tags');
    }
    public function productTags(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(ProductTagsModel::class, 'id_parent');
    }
  
    public function getComment(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(CommentModel::class, 'id_variant', 'id')->where("id_parent", 0)->whereRaw("FIND_IN_SET(?,status)", ['hienthi']);
    }
    public function productProperties(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(ProductPropertiesModel::class, 'id_parent');
    }
    protected static function booted()
    {
        static::deleting(function ($product) {
            $product->productTags()->forceDelete();
            $product->deleteSlug()->forceDelete();
            $product->getPhotos()->forceDelete();
            $product->getComment()->forceDelete();
            $product->productProperties()->forceDelete();
        });
    }
}