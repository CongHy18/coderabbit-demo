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

class ProductItemModel extends Model
{
    use HasFactory, TraitAttr, SoftDeletes;
    protected $guarded = [];
    protected $lang;
    protected $table = 'product_item';

    public function __construct()
    {
        parent::__construct();
        $this->lang = session()->get('locale') ?? config('app.lang_default');
    }
    public function getItems($select = [])
    {
        return $this->hasMany(ProductModel::class, 'id_item');
    }
    public function getCategoryList(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ProductListModel::class, 'id_list', 'id');
    }
    public function getCategoryCat(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ProductCatModel::class, 'id_cat', 'id');
    }
    public function getCategorySubs(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(ProductSubModel::class, 'id_item');
    }
    protected static function booted()
    {
        static::deleting(function ($productItem) {
            $productItem->deleteSlug()->forceDelete();
            $productItem->getPhotos()->forceDelete();
        });
    }
}