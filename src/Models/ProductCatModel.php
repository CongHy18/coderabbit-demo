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

class ProductCatModel extends Model
{
    use HasFactory, TraitAttr, SoftDeletes;
    protected $guarded = [];
    protected $lang;
    protected $table = 'product_cat';

    public function __construct()
    {
        parent::__construct();
        $this->lang = session()->get('locale') ?? config('app.lang_default');
    }
    public function getItems($select = [])
    {
        return $this->hasMany(ProductModel::class, 'id_cat');
    }
    public function getCategoryList(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ProductListModel::class, 'id_list', 'id');
    }
    public function getCategoryItems(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(ProductItemModel::class, 'id_cat');
    }
    public function getCategorySubs(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(ProductSubModel::class, 'id_cat');
    }
    protected static function booted()
    {
        static::deleting(function ($productCat) {
            $productCat->deleteSlug()->forceDelete();
            $productCat->getPhotos()->forceDelete();
        });
    }
}