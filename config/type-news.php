<?php
return [

    'tin-tuc' => [
        'title_main' => "tintuc",
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'tintuc'
        ],
        'routes' => true,
        'name_routes' => 'news',
        'slug_routes' => [
            'vi' => 'tin-tuc',
            'en' => 'news',
            'cn' => 'oshirase'
        ],
        'view' => true,
        'copy' => true,
        'slug' => true,
        'status' => ["noibat" => "noibat", "hienthi" => "hienthi"],
        'images' => [
            'photo' => [
                'title' => 'anhdaidien',
                'width' => 340,
                'height' => 230,
                'thumb' => '340x230x1'
            ],
        ],
        'show_images' => true,
        'name' => true,
        'desc' => true,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
        'schema' => true,
    ],

    'tuyen-dung' => [
        'title_main' => "tuyendung",
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'tuyendung'
        ],
        'routes' => true,
        'name_routes' => 'recruitment',
        'slug_routes' => [
            'vi' => 'tuyen-dung',
            'en' => 'recruitment',
            'cn' => 'saiyou'
        ],
        'view' => true,
        'copy' => true,
        'slug' => true,
        'status' => ["noibat" => "noibat", "hienthi" => "hienthi"],
        'images' => [
            'photo' => [
                'title' => 'anhdaidien',
                'width' => 340,
                'height' => 230,
                'thumb' => '340x230x1'
            ],
        ],
        'show_images' => true,
        'name' => true,
        'desc' => true,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
        'schema' => true,
    ],

    'album' => [
        'title_main' => "Album ảnh",
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'album'
        ],
        'routes' => true,
        'name_routes' => 'album',
        'slug_routes' => [
            'vi' => 'album',
            'en' => 'album',
            'cn' => 'album'
        ],
        'slug' => false,
        'status' => ["hienthi" => "hienthi"],
        'images' => [
            'photo' => [
                'title' => 'anhdaidien',
                'width' => '445',
                'height' => '531',
                'thumb' => '445x531x1'
            ]
        ],
        'show_images' => true,
        'name' => true,
        'view' => true,
        'seo' => false,
        'schema' => false,
        'gallery' => [
            'album' => [
                "title_main_photo" => "hinhanh",
                "title_sub_photo" => "hinhanh",
                "status_photo" => ["hienthi" => "hienthi"],
                "number_photo" => 3,
                "images_photo" => true,
                "avatar_photo" => true,
                "name_photo" => true,
                "width_photo" => 500,
                "height_photo" => 500,
                "thumb_photo" => '500x500x1'
            ],
        ],
    ],

    'chinh-sach' => [
        'title_main' => "chinhsach",
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'chinhsach'
        ],
        'routes' => true,
        'name_routes' => 'policy',
        'slug_routes' => [
            'vi' => 'chinh-sach',
            'en' => 'policy',
            'cn' => 'kiyaku'
        ],
        'view' => true,
        'copy' => true,
        'slug' => true,
        'status' => ["noibat" => "noibat", "hienthi" => "hienthi"],
        'name' => true,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
        'schema' => true,
    ],

    'ho-tro' => [
        'title_main' => "hotrokhachhang",
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'hotrokhachhang'
        ],
        'routes' => true,
        'name_routes' => 'support',
        'slug_routes' => [
            'vi' => 'ho-tro',
            'en' => 'support',
            'cn' => 'sapoto'
        ],
        'view' => true,
        'copy' => true,
        'slug' => true,
        'status' => ["noibat" => "noibat", "hienthi" => "hienthi"],
        'name' => true,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
        'schema' => true,
    ],

];
