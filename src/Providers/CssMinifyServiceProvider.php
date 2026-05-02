<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANICORE\Providers;

use NASANICORE\Core\ServiceProvider;
use NASANICORE\Helpers\CssMinify;

class CssMinifyServiceProvider extends ServiceProvider
{
    protected $defer = true;
    public function register(): void
    {
        $this->app->singleton('cssminify', function () {
            return new CssMinify();
        });
    }
    public function provides(){
        return ['cssminify'];
    }
}