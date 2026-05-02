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
class PurchaseRequest extends AbstractSignatureRequest
{
    protected $responseClass = PurchaseResponse::class;
    public function initialize(array $parameters = [])
    {
        parent::initialize($parameters);
        $this->setOrderInfo($this->getParameter('orderInfo') ?? '');
        $this->setExtraData($this->getParameter('extraData') ?? '');
        $this->setParameter('requestType', 'captureMoMoWallet');
        return $this;
    }
    public function getExtraData(): ?string
    {
        return $this->getParameter('extraData');
    }
    public function setExtraData(?string $data)
    {
        return $this->setParameter('extraData', $data);
    }
    public function getOrderInfo(): ?string
    {
        return $this->getParameter('orderInfo');
    }
    public function setOrderInfo(?string $info)
    {
        return $this->setParameter('orderInfo', $info);
    }
    protected function getSignatureParameters(): array
    {
        return [
            'partnerCode', 'accessKey', 'requestId', 'amount', 'orderId', 'orderInfo', 'returnUrl', 'notifyUrl',
            'extraData',
        ];
    }
}