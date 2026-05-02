<?php
return [
    'san-pham' => [
        'title_main' => 'tagssanpham',
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'tagsanpham'
        ],
        'slug' => true,
        'name' => true,
        'images' => [
            'photo' => [
                'title' => 'anhdaidien',
                'width' => '950',
                'height' => '630',
                'thumb' => '950x630x1'
            ],
        ],
        'show_images' => true,
        'status' => [
            "noibat" => 'noibat',
            "hienthi" => 'hienthi'
        ],
        'seo' => true,
        'width' => 300,
        'height' => 200,
        'thumb' => '100x100x1',
    ],
];