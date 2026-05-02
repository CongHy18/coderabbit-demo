<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANICORE\NASANIGateway\Payoo\Message;
use Omnipay\Common\Message\AbstractResponse;
class PurchaseResponse extends AbstractResponse
{
    private $endPointProduction = 'https://www.payoo.vn/v2/paynow/';
    private $endPointSandbox = 'https://newsandbox.payoo.com.vn/v2/paynow/';

    public function isSuccessful()
    {
        return false;
    }

    public function isPending()
    {
        return true;
    }

    public function isRedirect()
    {
        return true;
    }

    public function isTransparentRedirect()
    {
        return true;
    }

    public function getRedirectMethod()
    {
        return 'POST';
    }

    public function getRedirectUrl()
    {
        if ($this->request->getTestMode()) {
            return $this->endPointSandbox;
        }

        return $this->endPointProduction;
    }

    public function getRedirectData()
    {
        return $this->data;
    }

}