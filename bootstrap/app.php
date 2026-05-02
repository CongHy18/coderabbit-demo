<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

$app = new \NASANICORE\Core\Container(realpath(__DIR__ . '/../'));
$app->singleton(\NASANICORE\Core\App::class, function ($app) {
    return new \NASANICORE\Core\App($app);
});
return $app;