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
use NASANICORE\DatabaseCore\Eloquent\SoftDeletes;

class OrdersModel extends Model
{
    use HasFactory, SoftDeletes;
    public $timestamps = false;
    protected $guarded = [];
    protected $table = 'orders';

    public function getStatus(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsTo {
        return $this->belongsTo('NASANICORE\Models\OrderStatusModel', 'order_status');
    }
    public function getPayment(): \NASANICORE\DatabaseCore\Eloquent\Relations\BelongsTo {
        return $this->belongsTo('NASANICORE\Models\NewsModel', 'order_payment');
    }
    public function getMember() {
        //return $this->belongsTo('\NASANICORE\Models\Member', 'id_user');
    }
}