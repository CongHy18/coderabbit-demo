<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANICORE\NASANIGateway\VNPay\Message\Concerns;

use NASANICORE\NASANIGateway\VNPay\Support\Signature;

trait RequestSignature
{
    protected function generateSignature(string $hashType = 'sha512'): string
    {
        $data = [];
        $signature = new Signature(
            $this->getVnpHashSecret(),
            $hashType
        );
        foreach ($this->getSignatureParameters() as $parameter) {
            $data[$parameter] = $this->getParameter($parameter);
        }

        return $signature->generate($data);
    }
    protected function generateSignatureQueryTransaction(string $hashType = 'sha512'): string
    {
        $data = [];
        $signature = new Signature(
            $this->getVnpHashSecret(),
            $hashType
        );
        foreach ($this->getSignatureParameters() as $parameter) {
            $data[$parameter] = $this->getParameter($parameter);
        }
        return $signature->generateQueryTransaction($data);
    }
    abstract protected function getSignatureParameters(): array;
}