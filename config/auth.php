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
    'loginpage' => 'basic', //cover or basic
    'defaults' => [
        'guard' => 'admin'
    ],
    'guards' => [
        'admin' => [
            'driver' => 'session',
            'provider' => 'admin',
        ],
        'member' => [
            'driver' => 'session',
            'provider' => 'member',
        ],
    ],
    'providers' => [
        'admin' => [
            'driver' => 'eloquent',
            'model' => \NASANICORE\Models\UserModel::class,
            'table' => 'user'
        ],
        'member' => [
            'driver' => 'eloquent',
            'model' => \NASANICORE\Models\MemberModel::class,
            'table' => 'member'
        ],
    ]
];
