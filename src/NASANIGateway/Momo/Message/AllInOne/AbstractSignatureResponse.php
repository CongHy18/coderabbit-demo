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
use NASANICORE\NASANIGateway\MoMo\Message\AbstractSignatureResponse as BaseAbstractSignatureResponse;
abstract class AbstractSignatureResponse extends BaseAbstractSignatureResponse
{
    public function getCode(): ?string
    {
        return $this->data['errorCode'] ?? null;
    }
    public function getTransactionId(): ?string
    {
        return $this->data['orderId'] ?? null;
    }
    public function getTransactionReference(): ?string
    {
        return $this->data['transId'] ?? null;
    }
}