<?php

use NASANICORE\Core\Routing\NASANIRouter;

NASANIRouter::group(['namespace' => 'Web', 'middleware' => [\NASANICORE\Middlewares\LangRequest::class, \NASANICORE\Middlewares\CheckRedirect::class]], function () {
    NASANIRouter::group(['prefix' => config('app.site_path')], function () {
        NASANIRouter::get('/change-lang/{lang}', function ($lang) {
            if (\Illuminate\Support\Arr::has(config('app.langs'), $lang)) {
                session()->set('locale', $lang);
                app()->make('config')->set('app.seo_default', $lang);
                //response()->redirect(url('home',['language'=>$lang]));
            } else {
                session()->set('locale', config('app.lang_default'));
                response()->redirect(url('home', ['language' => config('app.lang_default')]));
            }
        })->name('langname');

        NASANIRouter::group(['type' => 'trang-chu'], function () {
            NASANIRouter::get('/', 'HomeController@index')->name('index.vi');
            NASANIRouter::get('/index', 'HomeController@index')->name('index.vi');
            NASANIRouter::get('/en', 'HomeController@index')->name('index.en');
            NASANIRouter::get('/cn', 'HomeController@index')->name('index.cn');
            NASANIRouter::get('/ja', 'HomeController@index')->name('index.ja');
        });

        NASANIRouter::group(['type' => 'tim-kiem', 'middleware' => [\NASANICORE\Middlewares\NoIndex::class]], function () {
            NASANIRouter::get('/tim-kiem', 'ProductController@search')->name('search.vi');
            NASANIRouter::get('/en/search', 'ProductController@search')->name('search.en');
            NASANIRouter::get('/cn/search', 'ProductController@search')->name('search.cn');
            NASANIRouter::get('/ja/search', 'ProductController@search')->name('search.ja');
        });


        NASANIRouter::group(['middleware' => [\NASANICORE\Middlewares\NoIndex::class]], function () {
            NASANIRouter::post('/lien-he-post', 'ContactController@submit')->name('lien-he-post');
            NASANIRouter::match(['get', 'post'], '/api/{method}', 'ApiController@index')->name('api');
            NASANIRouter::match(['get', 'post'], '/api/vi/{method}', 'ApiController@index')->name('api.vi');
            NASANIRouter::match(['get', 'post'], '/en/api/{method}', 'ApiController@index')->name('api.en');
            NASANIRouter::match(['get', 'post'], '/cn/api/{method}', 'ApiController@index')->name('api.cn');
            NASANIRouter::match(['get', 'post'], '/ja/api/{method}', 'ApiController@index')->name('api.ja');
        });

        NASANIRouter::get('/album-anh', 'PhotoController@album')->name('album');

        foreach (config('type.product') as $key => $config) {
            if (!empty($config['routes']) && !empty($config['slug_routes'])) {
                NASANIRouter::group(['type' => $key], function () use ($key, $config) {
                    $routeName = $config['name_routes'] ?? $key;
                    foreach ($config['slug_routes'] as $lang => $slug) {
                        $url = $lang === 'vi'
                            ? '/' . $slug
                            : '/' . $lang . '/' . $slug;
                        NASANIRouter::get($url, 'ProductController@index')
                            ->name($routeName . '.' . $lang);
                    }
                });
            }
        }

        foreach (config('type.news') as $key => $config) {
            if (!empty($config['routes']) && !empty($config['slug_routes'])) {
                NASANIRouter::group(['type' => $key], function () use ($key, $config) {
                    $routeName = $config['name_routes'] ?? $key;
                    foreach ($config['slug_routes'] as $lang => $slug) {
                        $url = $lang === 'vi'
                            ? '/' . $slug
                            : '/' . $lang . '/' . $slug;
                        NASANIRouter::get($url, 'NewsController@index')
                            ->name($routeName . '.' . $lang);
                    }
                });
            }
        }

        foreach (config('type.static') as $key => $config) {
            if (!empty($config['routes']) && !empty($config['slug_routes'])) {
                NASANIRouter::group(['type' => $key], function () use ($key, $config) {
                    $routeName = $config['name_routes'] ?? $key;
                    foreach ($config['slug_routes'] as $lang => $slug) {
                        $url = $lang === 'vi'
                            ? '/' . $slug
                            : '/' . $lang . '/' . $slug;
                        NASANIRouter::get($url, 'StaticController@index')
                            ->name($routeName . '.' . $lang);
                    }
                });
            }
        }

        NASANIRouter::group(['type' => 'lien-he'], function () {
            NASANIRouter::get('/lien-he', 'ContactController@index')->name('contact.vi');
            NASANIRouter::get('/en/contact', 'ContactController@index')->name('contact.en');
            NASANIRouter::get('/ja/toiawase', 'ContactController@index')->name('contact.ja');
        });

        if (env('CART_ENABLED', true)) {
            NASANIRouter::post('/cart/{action}', 'CartController@handle')->name('cart');
            NASANIRouter::group([], function () {
                NASANIRouter::get('/gio-hang', 'CartController@showcart')->name('giohang.vi');
                NASANIRouter::get('/en/cart', 'CartController@showcart')->name('giohang.en');
                NASANIRouter::get('/cn/cart', 'CartController@showcart')->name('giohang.cn');
            });
        }
        NASANIRouter::get('/{slug}', 'SlugController@handle')->where(['slug' => '.*'])->name('slugweb');
    });
});
