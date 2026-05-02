<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Helpers\Ckfinder;
use NASANICORE\Core\ServiceProvider;
use Symfony\Component\HttpKernel\HttpKernel;
use CKSource\CKFinder\Event\CKFinderEvent;
use Symfony\Component\HttpKernel\Kernel;

class CKFinderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        app()->make('config')->set('ckfinder', require __DIR__ . '/../../../config/ckfinder.php');
    }
}