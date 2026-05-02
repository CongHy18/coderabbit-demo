<?php
return [
    'san-pham' => [
        'title_main' => 'sanpham',
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'sanpham',
            'bre' => 'product'
        ],
        'copy' => true,
        'tags' => false,
        'slug' => true,
        'routes' => true,
        'name_routes' => 'product',
        'slug_routes' => [
            'vi' => 'san-pham',
            'en' => 'product',
            'ja' => 'seihin'
        ],
        'status' => ["noibat" => "Best Seller", "hienthi" => "hienthi"],
        'images' => [
            'photo' => [
                'title' => 'anhdaidien',
                'width' => 700,
                'height' => 500,
                'thumb' => '700x500x1'
            ],
        ],
        'show_images' => true,
        'gallery' => [
            'menu' => [
                "title_main_photo" => "hinhanh",
                "title_sub_photo" => "hinhanh",
                "status_photo" => ["hienthi" => "hienthi"],
                "number_photo" => 3,
                "images_photo" => true,
                "avatar_photo" => true,
                "name_photo" => true,
                "photo_width" => 600,
                "photo_height" => 600,
                "photo_thumb" => '410x350x1'
            ]
        ],
        'view' => true,
        'properties' => false,
        'code' => false,
        'quick_edit' => true,
        'regular_price' => true,
        'sale_price' => true,
        'discount' => true,
        'datePublish' => true,
        'name' => true,
        'desc' => true,
        'desc_cke' => false,
        'content' => true,
        'content_cke' => true,
        'schema' => true,
        'seo' => true,
        'group' => false,
        'categories' => [
            'list' => [
                'title_main_categories' => "danhmuccap1",
                'images' => [
                    'photo' => [
                        'title' => 'anhdaidien',
                        'width' => '500',
                        'height' => '500',
                        'thumb' => '500x500x1'
                    ],
                ],
                'copy_categories' => true,
                'show_images_categories' => true,
                'slug_categories' => true,
                'status_categories' => ["hienthi" => "hienthi"],
                'name_categories' => true,
                'desc_categories' => true,
                'desc_categories_cke' => true,
                'content_categories' => true,
                'content_categories_cke' => true,
                'seo_categories' => true,
            ],
            'cat' => [
                'title_main_categories' => "danhmuccap2",
                'images' => [
                    'photo' => [
                        'title' => 'anhdaidien',
                        'width' => '500',
                        'height' => '500',
                        'thumb' => '500x500x1'
                    ],
                ],
                'copy_categories' => false,
                'show_images_categories' => true,
                'slug_categories' => true,
                'status_categories' => ["hienthi" => "hienthi"],
                'name_categories' => true,
                'desc_categories' => true,
                'desc_categories_cke' => true,
                'content_categories' => true,
                'content_categories_cke' => true,
                'seo_categories' => true,
            ],
            'item' => [
                'title_main_categories' => "danhmuccap3",
                'images' => [
                    'photo' => [
                        'title' => 'anhdaidien',
                        'width' => '500',
                        'height' => '500',
                        'thumb' => '500x500x1'
                    ],
                ],
                'copy_categories' => true,
                'show_images_categories' => true,
                'slug_categories' => true,
                'status_categories' => ["hienthi" => "hienthi"],
                'name_categories' => true,
                'desc_categories' => true,
                'desc_categories_cke' => true,
                'content_categories' => true,
                'content_categories_cke' => true,
                'seo_categories' => true,
            ]
        ],
    ]
];
