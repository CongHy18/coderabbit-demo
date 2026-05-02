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

use NASANICORE\Core\Routing\EventHandler;
use NASANICORE\Core\Routing\NASANIRouter;

final class AppServiceProvider extends \Illuminate\Support\ServiceProvider
{
    public function register(): void {}

    public function provides()
    {
        return ['app_service'];
    }

    public function boot(): void
    {
        
    }
}