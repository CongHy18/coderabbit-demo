<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANICORE\NASANIGateway\Momo\Message\AllInOne;
use Omnipay\Common\Message\RedirectResponseInterface;
class PurchaseResponse extends AbstractSignatureResponse implements RedirectResponseInterface
{
    public function isSuccessful(): bool
    {
        return false;
    }
    public function isRedirect(): bool
    {
        return isset($this->data['payUrl']);
    }
    public function getRedirectUrl(): string
    {
        return $this->data['payUrl'];
    }
    protected function getSignatureParameters(): array
    {
        return [
            'requestId', 'orderId', 'message', 'localMessage', 'payUrl', 'errorCode', 'requestType',
        ];
    }
}