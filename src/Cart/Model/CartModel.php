<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Cart\Model;
use NASANICORE\DatabaseCore\Eloquent\Factories\HasFactory;
use NASANICORE\DatabaseCore\Eloquent\Model;

/**
 * @method static create(array $dataOrder)
 */
class CartModel extends Model
{
    use HasFactory;
    public $table = 'orders';
    protected $casts = [
        'info_user' => 'json',
        'order_detail' => 'json',
    ];
    protected $fillable = [
        'info_user',
        'id_user',
        'order_payment',
        'temp_price',
        'total_price',
        'code',
        'ship_price',
        'requirements',
        'notes',
        'numb',
        'order_detail',
    ];

}