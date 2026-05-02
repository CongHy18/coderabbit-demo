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

final class EventHandlerServiceProvider extends ServiceProvider
{
    public function register(): void {
        $this->app->singleton('event_handler', function () {
            return new \NASANICORE\Core\Routing\EventHandler();
        });
    }

    public function provides(){
        return ['event_handler'];
    }
}
