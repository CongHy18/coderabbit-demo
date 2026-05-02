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
use NASANICORE\DatabaseCore\Capsule\Manager as Capsule;
use NASANICORE\DatabaseCore\Eloquent\Model;

class DatabaseServiceProvider extends ServiceProvider
{
    protected $defer = true;
    public function register(): void
    {
        $capsule = new Capsule;

        $this->app->singleton('capsule', fn() => $capsule);
    }

    public function boot(): void
    {
        $this->app['capsule']->setEventDispatcher($this->app['events']);
        $defaultConnet = config('database.default');
        $this->app['capsule']->addConnection(config('database.connections.' . $defaultConnet));
        $this->app['capsule']->setAsGlobal();
        $this->app['capsule']->bootEloquent();
        $this->app->singleton('db', fn() =>  $this->app['capsule']->connection());
        Model::setEventDispatcher($this->app['events']);

        $setting = $this->app->make('db')->table('setting')->first();
        $optionSetting = json_decode($setting->options, true);
        $AdminUrl = $optionSetting['admin_url'] ?? '';
        $site_path = $this->app->make('config')->get('app.site_path');
        $this->app->make('config')->set('app.admin_prefix', $site_path . $AdminUrl);
    }

    public function provides()
    {
        return [
            'capsule',
            'db',
        ];
    }
}
