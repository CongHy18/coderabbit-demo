<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\NASANIGateway\VTCPay;

use Omnipay\Common\AbstractGateway;
use NASANICORE\NASANIGateway\VTCPay\Message\PurchaseRequest;
use NASANICORE\NASANIGateway\VTCPay\Message\NotificationRequest;
use NASANICORE\NASANIGateway\VTCPay\Message\CompletePurchaseRequest;

class Gateway extends AbstractGateway
{
    use Concerns\Parameters;
    use Concerns\ParametersNormalize;

    public function getName(): string
    {
        return 'VTCPay';
    }
    public function initialize(array $parameters = []): Gateway
    {
        return parent::initialize(
            $this->normalizeParameters($parameters)
        );
    }

    /**
     * {@inheritdoc}
     * @return \Omnipay\Common\Message\AbstractRequest|PurchaseRequest
     */
    public function purchase(array $options = []): PurchaseRequest
    {
        return $this->createRequest(PurchaseRequest::class, $options);
    }

    /**
     * {@inheritdoc}
     * @return \Omnipay\Common\Message\AbstractRequest|CompletePurchaseRequest
     */
    public function completePurchase(array $options = []): CompletePurchaseRequest
    {
        return $this->createRequest(CompletePurchaseRequest::class, $options);
    }

    /**
     * Khởi tạo IPN request tiếp nhận từ VTCPay gửi sang.
     *
     * @return \Omnipay\Common\Message\AbstractRequest|NotificationRequest
     */
    public function notification(array $options = []): NotificationRequest
    {
        return $this->createRequest(NotificationRequest::class, $options);
    }
}
