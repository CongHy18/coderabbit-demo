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
use NASANICORE\Core\View\View;

class ViewServiceProvider extends ServiceProvider
{
    protected $defer = true;
    public function boot(): void
    {
        $blade = $this->app->make('view');
        $blade->addAssetDict('assets/js/alpinejs.min.js', '//unpkg.com/alpinejs');
        $errorCallback = function ($key = null) {
            $errorArray = session()->getError();
            if (array_key_exists($key, $errorArray)) {
                session()->unset('flashError.' . $key);
                return implode('<br>', $errorArray[$key]);
            }
            return false;
        };
        $blade->setErrorFunction($errorCallback);
        $blade->directive('device', function ($device) {
            if ($device == 'mobile' || $device == 'tablet') {
                return "<?php if (\agent()->isMobile() || \agent()->isTablet()) : ?>";
            } else {
                return "<?php if (\agent()->isDesktop()) : ?>";
            }
        });
        $blade->directive('enddevice', function () {
            return "<?php endif; ?>";
        });
        $blade->directive('vite', function ($expression) {
            return "<?php echo vite($expression); ?>";
        });
        $blade->directive('lang', function ($expression) {
            return "{{__('web.$expression'}}";
        });
        if ((agent()->isMobile() || agent()->isTablet()) && config('app.mobile')) {
            app()->make('config')->set('view.view_templates', base_path('src/Views/mobile'));
        }
    }
    public function register(): void
    {
        $this->app->singleton('view', function () {
            return new View();
        });
    }
    public function provides()
    {
        return ['view'];
    }
}
