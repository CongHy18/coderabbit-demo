<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANICORE\NASANIGateway\Facade;

use NASANICORE\Core\Support\Facades\Facade;
use Omnipay\Common\CreditCard;

/**
 * @method static gateway(Gateway $class)
 */
class Gateway extends Facade
{
    public static function creditCard($parameters = null): CreditCard {
        return new CreditCard($parameters);
    }
    protected static function getFacadeAccessor(): string {
        return 'gateway';
    }
}