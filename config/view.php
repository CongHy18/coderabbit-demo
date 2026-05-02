<?php

/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

return [
    'compiled' => base_path('compiled'),
    'view_templates' => base_path('src/Views/templates'),
    'view_amp' => base_path('src/Views/amp'),
    'mode' => [
        'web' => NASANICORE\Core\View\BladeOne::MODE_AUTO,
        'admin' => NASANICORE\Core\View\BladeOne::MODE_AUTO
    ], //BladeOne::MODE_AUTO,BladeOne::MODE_DEBUG,BladeOne::MODE_FAST,BladeOne::MODE_SLOW

    'asset' => '/',
    'composer' => \NASANICORE\Controllers\Web\AllController::class,
    'composer_admin' => \NASANICORE\Controllers\Admin\AllController::class,
];
