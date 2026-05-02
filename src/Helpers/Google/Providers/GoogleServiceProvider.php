<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Helpers\Google\Providers;
use NASANICORE\Core\ServiceProvider;
use Google;
class GoogleServiceProvider extends ServiceProvider
{
   public function register(): void
    {
        $config = config('google');
        $this->app->bind(Client::class, function ($app) {
            $client = new Google\Client();
            $client->setAuthConfig(upload_path('client_secret_2_198288328127-52r5alcilqr43iqsjdfm1firj298l759.apps.googleusercontent.com.json'));
            $client->setRedirectUri(config('google.redirect_uri'));
            $client->addScope(config('google.scopes'));
            return $client;
        });
        $this->app->bind('google', function ($app) {
            $client = $app->make(Client::class);
            return $client;
        });
    }
}

