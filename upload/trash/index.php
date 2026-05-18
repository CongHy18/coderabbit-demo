<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.0 
 * Date 06-12-2025
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

const ROOT_PATH = __DIR__;
include_once( __DIR__ . '/vendor/autoload.php' );
$app = require __DIR__ . '/bootstrap/app.php';
$response = $app->make(NASANICORE\Core\App::class);
$response->run();