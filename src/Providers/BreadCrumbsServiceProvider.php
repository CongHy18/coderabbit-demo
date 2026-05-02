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
use NASANICORE\Helpers\BreadCrumbs;
class BreadCrumbsServiceProvider extends ServiceProvider
{
    protected $defer = true;
    public function register(): void
    {
        $this->app->singleton('breadcrumbs', function () {
            return new BreadCrumbs();
        });
    }
    public function provides(){
        return ['breadcrumbs'];
    }
}