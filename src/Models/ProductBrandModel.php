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

class ProductBrandModel extends Model
{
    use HasFactory,TraitAttr;
    protected $guarded = [];
    protected $table = 'product_brand';
    public function getItems($select = ['*'])
    {
        return $this->hasMany(ProductModel::class,'id_brand')
            ->select($select)
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
    }
}