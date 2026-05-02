<?php

$product = require_once "type-products.php";
$news = require_once "type-news.php";
$photo = require_once "type-photo.php";
$newsletters = require_once "type-newsletters.php";
$static = require_once "type-static.php";
$tags = env('TAGS_ENABLED', FALSE) ? require_once "type-tags.php" : null;
return  [
    'product' => $product,
    'news' => $news,
    'photo' =>  $photo,
    'newsletters' => $newsletters,
    'static' => $static,
    'tags' => $tags,
    'seo' => [
        'page' => (function () use ($product, $news, $photo) {
            $pages = array_merge($product, $news, $photo);
            $result = ['trang-chu' => 'trangchu'];
            foreach ($pages as $key => $value) {
                if (isset($value['routes']) && $value['routes'] === true) {
                    $result[$key] = $value['title_main'];
                }
            }
            return $result;
        })(),
        'sitemap' => (function () use ($product, $news, $static, $photo) {
            $sitemaps = array_merge($product, $news, $static, $photo);
            foreach ($sitemaps as $key => $value) {
                if (isset($value['website']) && (!empty($value['website']['type']['index']) || !empty($value['website']['type']))) {
                    $result[$key] = $value['title_main'];
                }
            }
            return $result;
        })(),
        'type' => [
            'trang-chu' => "trangchu",
        ],
        'width' => 300,
        'height' => 300,
        'thumb' => '300x300x1',
    ],
    'setting' => [
        'cau-hinh' => [
            'title_main' => "thongtincongty",
            'address' => true,
            'phone' => true,
            'hotline' => true,
            'zalo' => true,
            'email' => true,
            'website' => true,
            'fanpage' => true,
            'coords' => true,
            'coords_iframe' => true,
            'worktime' => true,
            'tiktok' => false,
            'ai' => env('AI_ENABLED', FALSE) ? TRUE : FALSE,
            'link_googlemaps'  => true,
        ],
        'dieu-huong' => [
            'title_main' => "dieuhuong",
            'old_link' => true,
            'new_link' => true,
            '302' => true
        ],
        'chen-link-tu-khoa' => [
            'title_main' => "chenlinkchotukhoa",
            'name' => true,
            'link' => true,
            'status' => ["hienthi" => "hienthi"],
        ]
    ],
    'extensions' => [
        'popup' => [
            'title_main' => "popup",
            'images' => true,
            'status' => ["hienthi" => "hienthi"],
            'width' => 800,
            'height' => 800,
            'thumb' => '800x800x1',
        ],
        'hotline' => [
            'title_main' => "dienthoai",
            'status' => ["hienthi" => "hienthi"],
            'images' => true,
            'width' => 50,
            'height' => 50,
            'thumb' => '50x50x2',
        ],
        'social' => [
            'title_main' => "tienich",
            'status' => ["hienthi" => "hienthi"],
            'images' => false,
            'width' => 50,
            'height' => 50,
            'thumb' => '50x50x2',
        ],
    ],
    'users' => env('USERS_ENABLED', FALSE) ? [
        'active' => TRUE,
        'admin' => TRUE,
        'member' => TRUE,
        'permission' => TRUE,
    ] : null,
    'quicklink' => env('QUICKLINK_ENABLED', FALSE) ? [
        'san-pham' => [
            'link' => ['com' => 'product', 'act' => 'add', 'type' => 'san-pham'],
            'icon' => '<i class="ti ti-package-import fs-4"></i>',
            'title' => 'Sản phẩm',
            'sub_title' => 'Thêm sản phẩm'
        ],
        'tin-tuc' => [
            'link' => ['com' => 'news', 'act' => 'add', 'type' => 'tin-tuc'],
            'icon' => '<i class="ti ti-news fs-4"></i>',
            'title' => 'Tin tức',
            'sub_title' => 'Thêm bài viết'
        ]
    ] : null,
    'order' => env('ORDER_ENABLED', FALSE) ? [
        'don-hang' => [
            'title_main' => "donhang",
            'excel' => FALSE,
            'search' => TRUE,
        ],
    ] : null,
    'comment' => env('COMMENT_ENABLED', FALSE) ? [
        'binh-luan' => [
            'title_main' => "binhluan",
            'status' => ["hienthi" => "duyettin"],
        ]
    ] : null,
    'link' => env('LINK_ENABLED', FALSE) ? [
        'url' => [
            'title_main' => "linhnoidung",
            'name' => TRUE,
            'link' => TRUE,
            'status' => ["hienthi" => "hienthi"],
        ]
    ] : null,

    'trash' => [
        'thung-rac' => [
            'title_main' => "thungrac",
            'name' => true,
            'link' => true,
            'status' => ["hienthi" => "hienthi"],
        ]
    ],
    'categoriesProperties' => false,
    'properties' => env('PROPERTIES_ENABLED', FALSE) ? [
        'san-pham' => [
            'title_main' => "thuoctinh",
            'slug' => true,
            'images' => true,
            'name' => true,
            'status' => ["hienthi" => "hienthi"],
            'categories' => [
                'list' => [
                    'title_main_categories' => "danhmuccap1",
                    'slug_categories' => true,
                    'name_categories' => true,
                    'status_categories' => ["hienthi" => "hienthi", "search" => "timkiem", "cart" => "giohang", "photo" => "hinhanh"],
                ]
            ]
        ]
    ] : null,
    'places' => env('PLACES_ENABLED', FALSE) ? [
        'dia-chi' => [
            'title_main' => "diachi",
            'slug' => TRUE,
            'status' => ["hienthi" => "hienthi"],
            'categories' => [
                'list' => [
                    'title_main_categories' => "Tỉnh/Thành phố",
                    'name_categories' => TRUE,
                    'slug_categories' => TRUE,
                    'status_categories' => ["hienthi" => "hienthi"],
                ],
                'cat' => [
                    'title_main_categories' => "Quận/Huyện",
                    'name_categories' => TRUE,
                    'slug_categories' => TRUE,
                    'status_categories' => ["hienthi" => "hienthi"],
                ],
                'item' => [
                    'title_main_categories' => "Phường/Xã",
                    'name_categories' => TRUE,
                    'slug_categories' => TRUE,
                    'status_categories' => ["hienthi" => "hienthi"],
                ]
            ]
        ]
    ] : null,
    'type_img' => 'jpg,gif,png,jpeg,gif,webp',
    'type_file' => 'doc,docx,pdf,rar,zip,ppt,pptx,xls,xlsx',
    'type_video' => 'mp3,mp4',
    'table' => ['product', 'news', 'static'],
    'table_trash' => [
        \NASANICORE\Models\ProductModel::class,
        \NASANICORE\Models\ProductListModel::class,
        \NASANICORE\Models\ProductCatModel::class,
        \NASANICORE\Models\ProductItemModel::class,
        \NASANICORE\Models\ProductSubModel::class,
        \NASANICORE\Models\NewsModel::class,
        \NASANICORE\Models\NewsListModel::class,
        \NASANICORE\Models\NewsCatModel::class,
        \NASANICORE\Models\NewsItemModel::class,
        \NASANICORE\Models\NewsSubModel::class,
        \NASANICORE\Models\PhotoModel::class,
        \NASANICORE\Models\TagsModel::class,
        \NASANICORE\Models\OrdersModel::class,
        \NASANICORE\Models\PropertiesListModel::class,
        \NASANICORE\Models\PropertiesModel::class,
    ],
    'folder' => [
        'product',
        'product_list',
        'product_cat',
        'product_item',
        'product_sub',
        'product_brand',
        'news',
        'news_list',
        'news_cat',
        'news_item',
        'news_sub',
        'static',
        'gallery',
        'photo',
        'properties',
        'seopage'
    ],
    'link_content' => ['content', 'promotion']
];
