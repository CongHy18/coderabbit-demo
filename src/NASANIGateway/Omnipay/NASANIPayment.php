<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\NASANIGateway\Omnipay;
use NASANICORE\NASANIGateway\Omnipay\GatewayFactory;

class NASANIPayment extends \Omnipay\Omnipay
{
    private static $factory;
    public static function getFactory()
    {
        if (is_null(self::$factory)) {
            self::$factory = new GatewayFactory;
        }
        return self::$factory;
    }
    public static function setFactory(GatewayFactory|\Omnipay\Common\GatewayFactory $factory = null)
    {
        self::$factory = $factory;
    }
    public static function __callStatic($method, $parameters)
    {
        $factory = self::getFactory();

        return call_user_func_array(array($factory, $method), $parameters);
    }
}