<?php

/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Controllers\Web;

use NASANICORE\Controllers\Controller;
use NASANICORE\Models\PhotoModel;
use NASANICORE\Models\SettingModel;
use NASANICORE\Models\NewsModel;
use NASANICORE\Models\StaticModel;
use NASANICORE\Models\ExtensionsModel;
use NASANICORE\Models\ProductListModel;
use NASANICORE\Models\NewsListModel;
use NASANICORE\Models\ProductCatModel;
use NASANICORE\Core\Container;
use Statistic;

class AllController extends Controller
{
    function composer($view): void
    {

        $lang = $this->lang;
        $sluglang = 'slug' . $lang;
        $all = remember('all' . $lang, 86400, function () use ($sluglang, $lang) {
            $logoPhoto = PhotoModel::where('type', 'logo')->first();
            $logoPhotoFooter = PhotoModel::where('type', 'logo-footer')->first();
            $favicon = PhotoModel::where('type', 'favicon')->first();
            $group_photos = PhotoModel::select('*')
                ->whereIn('type', ['social', 'social-footer', 'chen-link-tu-khoa', 'album-footer'])
                ->whereRaw("FIND_IN_SET(?, status)", ['hienthi'])
                ->orderBy('numb', 'asc')
                ->orderBy('id', 'desc')
                ->get();
            $social = $group_photos->where('type', 'social');
            $socialHeader = $group_photos->where('type', 'social-footer');
            $socialFooter = $group_photos->where('type', 'social-footer');
            $albumFooter = $group_photos->where('type', 'album-footer');
            $keyw = $group_photos->where('type', 'chen-link-tu-khoa');
            $footer = StaticModel::where('type', 'footer')->whereRaw('FIND_IN_SET(?, status)', ['hienthi'])->first();
            $title_header = StaticModel::where('type', 'loi-gioi-thieu')->whereRaw('FIND_IN_SET(?, status)', ['hienthi'])->first();
            $bannerText = StaticModel::where('type', 'banner-header')->whereRaw('FIND_IN_SET(?, status)', ['hienthi'])->first();
            $extHotline = ExtensionsModel::where('type', 'hotline')->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])->first();
            $extSocial = ExtensionsModel::where('type', 'social')->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])->first();
            $extPopup = ExtensionsModel::where('type', 'popup')->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])->first();

            $policy = NewsModel::where('type', 'chinh-sach')
                ->whereRaw('FIND_IN_SET(?, status)', ['hienthi'])
                ->orderBy('numb', 'asc')
                ->orderBy('id', 'desc')
                ->get();
                
            $support = NewsModel::where('type', 'ho-tro')
                ->whereRaw('FIND_IN_SET(?, status)', ['hienthi'])
                ->orderBy('numb', 'asc')
                ->orderBy('id', 'desc')
                ->get();

            $productList = ProductListModel::where('type', 'san-pham')
                ->whereRaw('FIND_IN_SET(?, status)', ['hienthi'])
                ->orderBy('numb', 'asc')
                ->orderBy('id', 'desc')
                ->get();

            $newsList = NewsListModel::where('type', 'tin-tuc')
                ->whereRaw('FIND_IN_SET(?, status)', ['hienthi'])
                ->orderBy('numb', 'asc')
                ->orderBy('id', 'desc')
                ->get();

            $setting = SettingModel::select('*')->first();
            $optSetting = json_decode($setting['options'], true);
            $configType = json_decode(json_encode(config('type')));
            return get_defined_vars();
        });
        $view->includeScope = true;
        $view->share($all);
    }
}
