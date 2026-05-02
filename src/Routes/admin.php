<?php

/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

use NASANICORE\Core\Routing\NASANIRouter;
NASANIRouter::group(['namespace' => 'Admin', 'prefix' => config('app.admin_prefix'), 'middleware' => \NASANICORE\Middlewares\LoginAdmin::class], function () {
    NASANIRouter::get('/change-lang-admin/{lang}', function ($lang) {
        if(\Illuminate\Support\Arr::has(config('app.langs'),$lang)){
            session()->set('locale-admin',$lang); 
            response()->redirect(linkReferer());
        }else{  
            session()->set('locale-admin',config('app.lang_default'));
            response()->redirect(url('home',['language'=>config('app.lang_default')]));
        }
    })->name('langnameadmin');
    NASANIRouter::all('/ckfinder/connector', '\NASANICORE\Helpers\Ckfinder\Controller\CKFinderController@requestAction')
        ->name('ckfinder_connector');
    NASANIRouter::all('/ckfinder/browser', '\NASANICORE\Helpers\Ckfinder\Controller\CKFinderController@browserAction')
        ->name('ckfinder_browser');
    NASANIRouter::get('/delete-cache', function () {
        Statistic::DeleteRecord();
        deleteOldThumbnails();
        transfer('Xóa cache thành công !', 1, PeceeRequest()->getHeader('http_referer'));
    })->name('deleteCache');
    NASANIRouter::get('/delete-cache/{path}', function ($path) {
        if (!in_array($path, ['thumbs', 'watermarks'])) {
            transfer('Không thể thao tác trên thư mục ' . $path, 0, PeceeRequest()->getHeader('http_referer'));
            exit;
        }
        deleteOldThumbnails($path);
        transfer('Xóa cache thành công !', 1, PeceeRequest()->getHeader('http_referer'));
    });
    NASANIRouter::get('/ckfinder/', 'CKFController@show');
    NASANIRouter::get('/', 'HomeController@index')->name('index');
    NASANIRouter::get('/home', 'HomeController@index')->name('home');
    NASANIRouter::match(['get', 'post'], '/user/login', 'UserController@login')->name('loginAdmin');
    NASANIRouter::get('/user/logout', 'UserController@logout')->name('logoutAdmin');
    NASANIRouter::group(['middleware' => \NASANIPermission\Middlewares\PermissionAdmin::class], function () {
        NASANIRouter::get('/status', 'ApiController@status')->name('status');
        NASANIRouter::get('/slug', 'ApiController@slug')->name('slug');
        NASANIRouter::get('/numb', 'ApiController@numb')->name('numb');
        NASANIRouter::get('/copy', 'ApiController@copy')->name('copy');
        NASANIRouter::get('/quick-view', 'ApiController@quickview')->name('quick-view');
        NASANIRouter::post('/category', 'ApiController@category')->name('category');
        NASANIRouter::post('/deletephoto', 'ApiController@deletephoto')->name('deletephoto');
        NASANIRouter::post('/deleteimg', 'ApiController@deleteimg')->name('deleteimg');
        NASANIRouter::post('/delete-folder', 'ApiController@deleteFolder')->name('delete-folder');
        NASANIRouter::post('/upload-file', 'ApiController@uploadFile')->name('upload-file');
        NASANIRouter::post('/create-folder', 'ApiController@createFolder')->name('create-folder');
        NASANIRouter::post('/unused-photos', 'ApiController@unusedPhotos')->name('unused-photos');
        NASANIRouter::post('/delete-file', 'ApiController@deletefile')->name('delete-file');
        NASANIRouter::post('/restore', 'ApiController@restore')->name('restore');
        NASANIRouter::post('/check-link', 'ApiController@checklink')->name('checklink');
        NASANIRouter::post('/category-group', 'ApiController@categoryGroup')->name('categoryGroup');
        NASANIRouter::post('/filer', 'ApiController@filer')->name('filer');
        NASANIRouter::post('/database', 'ApiController@database')->name('database');
        NASANIRouter::post('/place', 'ApiController@place')->name('place');
        NASANIRouter::post('/properties', 'ApiController@properties')->name('properties');
        NASANIRouter::post('/propertiesList', 'ApiController@propertiesList')->name('propertiesList');
        NASANIRouter::post('/readmail', 'ApiController@readmail')->name('readmail');
        NASANIRouter::post('/reset-link', 'ApiController@resetlink')->name('resetlink');
        NASANIRouter::post('/load-status', 'ApiController@loadstatus')->name('loadstatus');
        NASANIRouter::get('/permission/man', 'PermissionController@index')->name('permission');
        NASANIRouter::get('/permission/add', 'PermissionController@add')->name('permission_add');
        NASANIRouter::post('/permission/save', 'PermissionController@save')->name('permission_save');
        NASANIRouter::get('/permission/edit/', 'PermissionController@edit', ['as' => 'permission_edit']);
        NASANIRouter::get('/permission/delete', 'PermissionController@delete')->name('permission_delete');
        NASANIRouter::get('/members/man', 'MemberController@index')->name('member');
        NASANIRouter::get('/members/add', 'MemberController@add')->name('member.add');
        NASANIRouter::post('/members/save', 'MemberController@save')->name('member.save');
        NASANIRouter::get('/members/edit/', 'MemberController@edit', ['as' => 'member.edit']);
        NASANIRouter::get('/members/delete', 'MemberController@delete')->name('member.delete');
        NASANIRouter::get('/users/man', 'UserController@index')->name('user');
        NASANIRouter::get('/users/add', 'UserController@add')->name('user.add');
        NASANIRouter::post('/users/save', 'UserController@save')->name('user.save');
        NASANIRouter::get('/users/edit/', 'UserController@edit', ['as' => 'user.edit']);
        NASANIRouter::get('/users/delete', 'UserController@delete')->name('user.delete');
        NASANIRouter::get('/folder/man', 'FolderController@man')->name('folder');
        NASANIRouter::match(['get', 'post'], '/{com}/{act}/{type}', 'SlugController@handle')->name('admin');
    });
});
