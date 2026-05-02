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

use Omnipay\Common\GatewayInterface;

class Helper extends \Omnipay\Common\Helper
{
    public static function getGatewayClassName($shortName)
    {
        if (0 === strpos($shortName, '\\') || 0 === strpos($shortName, 'Omnipay\\')) {
            return $shortName;
        }
        if (is_subclass_of($shortName, GatewayInterface::class, true)) {
            return $shortName;
        }
        $shortName = str_replace('_', '\\', $shortName);
        if (false === strpos($shortName, '\\')) {
            $shortName .= '\\';
        }
        return '\\NASANICORE\NASANIGateway\\'.$shortName.'Gateway';
    }
}