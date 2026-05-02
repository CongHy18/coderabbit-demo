<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANICORE\NASANIGateway\Providers;

use NASANICORE\Core\ServiceProvider;
use NASANICORE\NASANIGateway\GatewayManager;
use NASANICORE\NASANIGateway\Omnipay\GatewayFactory;

class GatewayServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('gateway', function ($app) {
            $defaults = $app['config']->get('gateways.defaults', array());
            return new GatewayManager($app, new GatewayFactory, $defaults);
        });
    }
}