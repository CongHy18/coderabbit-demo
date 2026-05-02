<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\NASANIGateway\VTCPay\Concerns;
trait Parameters
{
    /**
     * Trả về mã website.
     *
     * @return null|string
     */
    public function getWebsiteId(): ?string
    {
        return $this->getParameter('website_id');
    }

    /**
     * Thiết lập mã website.
     *
     * @param  null|string  $id
     *
     * @return $this
     */
    public function setWebsiteId(?string $id)
    {
        return $this->setParameter('website_id', $id);
    }

    /**
     * Trả về mã bảo mật.
     *
     * @return null|string
     */
    public function getSecurityCode(): ?string
    {
        return $this->getParameter('security_code');
    }

    /**
     * Thiết lập mã bảo mật dùng để tạo chữ ký dữ liệu.
     *
     * @param  string  $code
     *
     * @return $this
     */
    public function setSecurityCode(?string $code)
    {
        return $this->setParameter('security_code', $code);
    }
}
