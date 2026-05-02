<?php
return [
    'timezone' => env('APP_TIMEZONE'),
    'site_path' => env('SITE_PATH'),
    'url' => env('URL'),
    'asset' => env('SSL') . env('URL') . env('APP_URL'),
    'admin' => env('APP_URL') . "admin/",
    "token" => md5(env('MSHD', '')),
    "author" => env('AUTHOR'),
    "environment" => env('ENVIRONMENT', 'dev'),
    "mobile" => env('MOBILE', 'false'),
    'random_key' => env('RANDOM_KEY'),
    'secretkey' => '!@*S3cr3tP3pp3r',
    'recaptcha' => [
        'active' => env('CF_RECAPTCHA', false),
        'urlapi' => env('CF_URLAPI'),
        'sitekey' => env('CF_SITEKEY'),
        'secretkey' => env('CF_SECRETKEY')
    ],
    'oneSignal' => array(
        'active' => env('ONE_ACTIVE', true),
        'id' => env('ONE_ID'),
        'restId' => env('ONE_RESTID')
    ),
    'langs' => env('LANG_ENABLED', false)
        ? ['vi' => 'Tiếng Việt', 'en' => 'Tiếng Anh', 'cn' => 'Tiếng Trung']
        : ['vi' => 'Tiếng Việt',],
    'slugs' => env('LANG_ENABLED', false)
        ? ['vi' => 'Tiếng Việt', 'en' => 'Tiếng Anh', 'cn' => 'Tiếng Trung']
        : ['vi' => 'Tiếng Việt',],
    'cart_enabled' => env('CART_ENABLED', false),
    'lang_enabled' => env('LANG_ENABLED', false),
    'statistic_keyword_enabled' => env('STATISTIC_KEYWORD_ENABLED', false),
    'lang_admin' => env('LANG_ADMIN', false),
    'linkdefault' => ['cart'],
    'lang_default' => env('LANG_DEFAULT', 'vi'),
    'seo_default' => env('LANG_SEO_DEFAULT', 'vi'),
    'slug_default' => env('SLUG_SEO_DEFAULT', 'en'),
    'langconfig' => env('LANG_CONFIG', 'session'),
    'cache_file' => env('CACHE_HTML', false),
    'cache_pages_time' => env('CACHE_HTML_TIME', 10),
    'cache_css' => env('CACHE_CSS', false),
    'cache_js' => env('CACHE_JS', false),
    'nocache' => [],
    'web_prefix' => substr(env('SITE_PATH'), 0, -1) . ((env('LANG_CONFIG') == 'link') ? '/{language}' : ''),
    'admin_prefix' => (env('SITE_PATH') . 'admin'),
    'useWebp' => true,
    'aliases' => [
        "Email" => \NASANICORE\Core\Support\Facades\Email::class,
        "Comment" => \NASANICORE\Core\Support\Facades\Comment::class,
        "Cart" => \NASANICORE\Facade\Cart::class,
        "Event" => \NASANICORE\Facade\Event::class,
        "Clockwork" => \NASANICORE\Helpers\Clockwork\Facade::class,
        "EventHandler" => \NASANICORE\Facade\EventHandler::class
    ],
    'providers' => [
        \NASANICORE\Providers\EmailServiceProvider::class,
        \NASANICORE\Providers\CommentServiceProvider::class,
        \NASANICORE\Cart\CartServiceProvider::class,
        \NASANICORE\Helpers\Ckfinder\CKFinderServiceProvider::class,
    ]
];
