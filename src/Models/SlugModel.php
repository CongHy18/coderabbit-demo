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

class SlugModel extends Model
{
    use HasFactory,TraitAttr;
    protected $guarded = [];
    protected $table = 'slug';
    public function getStatus($model) {
	    return $this->belongsTo($model,'id_parent','id')
            ->select('id')
            ->whereRaw("FIND_IN_SET(?, status)", ['hienthi']);
	}
}
