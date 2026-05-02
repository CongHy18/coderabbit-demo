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
use Omnipay\Common\Message\AbstractRequest;
use NASANICORE\NASANIGateway\VNPay\Concerns\Parameters;
use NASANICORE\NASANIGateway\VNPay\Concerns\ParametersNormalization;

class IncomingRequest extends AbstractRequest
{
    use Parameters;
    use ParametersNormalization;
    public function getData(): array
    {
        call_user_func_array(
            [$this, 'validate'],
            array_keys($parameters = $this->getIncomingParameters())
        );

        return $parameters;
    }
    public function sendData($data): SignatureResponse
    {
        return $this->response = new SignatureResponse($this, $data);
    }
    public function initialize(array $parameters = [])
    {
        parent::initialize(
            $this->normalizeParameters($parameters)
        );

        foreach ($this->getIncomingParameters() as $parameter => $value) {
            $this->setParameter($parameter, $value);
        }

        return $this;
    }
    protected function getIncomingParameters(): array
    {
        return $this->httpRequest->query->all();
    }
}