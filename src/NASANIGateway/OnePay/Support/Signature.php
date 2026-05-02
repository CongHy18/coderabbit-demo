<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\NASANIGateway\OnePay\Support;
class Signature
{
    protected $hashKey;
    public function __construct(string $hashKey)
    {
        $this->hashKey = pack('H*', $hashKey);
    }
    public function generate(array $data): string
    {
        ksort($data);
        $dataSign = urldecode(http_build_query($data));
        return strtoupper(hash_hmac('SHA256', $dataSign, $this->hashKey));
    }
    public function validate(array $data, string $expect): bool
    {
        $actual = $this->generate($data);

        return 0 === strcasecmp($expect, $actual);
    }
}
