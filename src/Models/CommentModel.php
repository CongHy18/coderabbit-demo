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

class CommentModel extends Model
{
    use HasFactory,TraitAttr;
    protected $guarded = [];
    protected $table = 'comment';

    public function replies(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(CommentModel::class, 'id_parent', 'id');
    }

    public function getReplies(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany(CommentModel::class, 'id_parent', 'id')->where("id_parent", '<>', 0)->whereRaw("FIND_IN_SET(?,status)", ['hienthi']);
    }

}