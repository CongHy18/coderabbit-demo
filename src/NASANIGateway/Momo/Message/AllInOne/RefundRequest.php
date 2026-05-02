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

class RefundRequest extends AbstractSignatureRequest
{
    protected $responseClass = RefundResponse::class;
    public function initialize(array $parameters = [])
    {
        parent::initialize($parameters);
        $this->setParameter('requestType', 'refundMoMoWallet');

        return $this;
    }
    public function getTransactionId(): ?string
    {
        return $this->getTransId();
    }
    public function setTransactionId($value)
    {
        return $this->setTransId($value);
    }
    public function getTransId(): ?string
    {
        return $this->getParameter('transId');
    }
    public function setTransId(?string $id)
    {
        return $this->setParameter('transId', $id);
    }
    protected function getSignatureParameters(): array
    {
        return [
            'partnerCode', 'accessKey', 'requestId', 'amount', 'orderId', 'transId', 'requestType',
        ];
    }
}