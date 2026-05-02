<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANICORE\NASANIGateway\VNPay\Message;
use Omnipay\Common\Message\AbstractResponse;

class Response extends AbstractResponse
{
    use Concerns\ResponseProperties;
    public function isSuccessful(): bool
    {
        return '00' === $this->getCode();
    }
    public function isCancelled(): bool
    {
        return '24' === $this->getCode();
    }
    public function getCode(): ?string
    {
        return $this->data['vnp_ResponseCode'] ?? null;
    }
    public function getTransactionId(): ?string
    {
        return $this->data['vnp_TxnRef'] ?? null;
    }
    public function getTransactionReference(): ?string
    {
        return $this->data['vnp_TransactionNo'] ?? null;
    }
    public function getMessage(): ?string
    {
        return $this->data['vnp_Message'] ?? null;
    }
}