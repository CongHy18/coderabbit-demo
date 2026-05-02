<?php
return [
    'gioi-thieu' => [
        'title_main' => "gioithieu",
        'website' => [
            'title' => 'gioithieu'
        ],
        'routes' => true,
        'name_routes' => 'intro',
        'slug_routes' => [
            'vi' => 'gioi-thieu',
            'en' => 'intro',
            'ja' => 'kanshin',
            'cn' => 'gaishu',
        ],
        'images' => [
            'photo' => [
                'title' =>  'hinhanh',
                'width' => '600',
                'height' => '400',
                'thumb' => '600x400x1'
            ]
        ],
        'status' => ["hienthi" => "hienthi"],
        'name' => true,
        'desc' => true,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
    ],

    'lien-he' => [
        'title_main' => "lienhe",
        'website' => [
            'title' => 'lienhe'
        ],
        'images' => [
            'photo' => [
                'title' =>  'hinhanh',
                'width' => '300',
                'height' => '300',
                'thumb' => '300x300x1'
            ]
        ],
        'status' => ["hienthi" => "hienthi"],
        'name' => true,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
    ],
    'footer' => [
        'title_main' => "footer",
        'name' => true,
        'desc' => false,
        'content' => true,
        'status' => ["hienthi" => "hienthi"],
        'content_cke' => true,
    ],

    'loi-gioi-thieu' => [
        'title_main' => "loigioithieu",
        'name' => true,
        'status' => ["hienthi" => "hienthi"],
        'desc' => false,
    ],
    'banner-header' => [
        'title_main' => "Banner Header",
        'name' => true,
        'desc' => true,
        'status' => ["hienthi" => "hienthi"],
    ],
    'slogan' => [
        'title_main' => "Slogan",
        'name' => true,
        'status' => ["hienthi" => "hienthi"],
    ],
];
