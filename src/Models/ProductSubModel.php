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

class ProductSubModel extends Model
{
    use HasFactory,TraitAttr,SoftDeletes;
    protected $guarded = [];
    protected $table = 'product_sub';

    protected $lang;

    public function __construct()
    {
        parent::__construct();
        $this->lang = session()->get('locale') ?? config('app.lang_default');
    }
    public function getItems($select = [])
    {
        return $this->hasMany(ProductModel::class,'id_sub')
            ->select(['id','id_list','name'.$this->lang,'regular_price', 'sale_price', 'discount', 'photo',...$select])
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi']);
    }
    public function getCategoryList(): \NASANICORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(ProductListModel::class,'id_list','id');
    }
    public function getCategoryCat(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ProductCatModel::class,'id_cat','id');
    }
    public function getCategoryItem(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ProductItemModel::class,'id_item','id');
    }
    protected static function booted()
    {
        static::deleting(function ($productSub) {
            $productSub->deleteSlug()->forceDelete();
            $productSub->getPhotos()->forceDelete();
        });
    }
}