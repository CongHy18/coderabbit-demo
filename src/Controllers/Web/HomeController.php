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

use Carbon\Carbon;
use Illuminate\Http\Request;
use NASANICORE\Controllers\Controller;
use NASANICORE\Models\PhotoModel;
use NASANICORE\Models\NewsModel;
use NASANICORE\Models\ProductModel;
use NASANICORE\Models\ProductListModel;
use NASANICORE\Models\SettingModel;
use NASANICORE\Models\StaticModel;
use NASANICORE\Models\TagsModel;
use NASANICORE\Core\Support\Facades\View;

class HomeController extends Controller
{
    public function index(Request $request)
    {

        $lang = $this->lang;
        $home = remember('home' . $lang, 86400, function () {
            $getPhotos = fn($type) => PhotoModel::select('*')
                ->where('type', $type)
                ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
                ->orderBy('numb')
                ->orderByDesc('id')
                ->get();

            $getStatic = fn($type) => StaticModel::with('getGallery')
                ->where('type', $type)
                ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
                ->first();


            $productNew = ProductModel::select('*')
                ->where('type', 'san-pham')
                ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
                ->whereRaw("FIND_IN_SET(?,status)", ['noibat'])
                ->orderBy('numb')
                ->orderByDesc('id')
                ->get();


            $article = NewsModel::whereIn('type', ['tin-tuc', 'video', 'thong-ke',  'tieu-chi',  'album', 'dich-vu', 'feedback'])
                ->with(['getGallery' => fn($q) => $q->select('id', 'id_parent', 'name', 'photo')
                    ->orderBy('numb')
                    ->orderByDesc('id')])
                ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
                ->orderBy('numb')
                ->orderByDesc('id')
                ->get();

            $blog = $article?->where('type', 'tin-tuc')
                ->filter(fn($i) => in_array('noibat', explode(',', $i->status)))
                ->values();

            $service = $article?->where('type', 'dich-vu')
                ->filter(fn($i) => in_array('noibat', explode(',', $i->status)))
                ->values();

            $statistic = $article?->where('type', 'thong-ke')->values();
            $criteria = $article?->where('type', 'tieu-chi')->values();
            $albumHome = $article?->where('type', 'album')->values();
            $videonb = $article?->where('type', 'video')->values();
            $feedback = $article?->where('type', 'feedback')->values();



            return compact(
                'productNew',
                'article',
                'blog',
                'criteria',
                'feedback',
                'service',
                'videonb',
                'statistic',
                'albumHome',
            ) + [
                'slideshow' => $getPhotos('slideshow'),
                'banner' => $getPhotos('banner'),
                'slogan' => $getStatic('slogan'),
                'intro' => $getStatic('gioi-thieu'),
            ];
        });
        /* SEO */
        $titleMain = SettingModel::pluck('name' . $this->lang)->first();

        $this->seoPage($titleMain);
        return View::share('com', 'trang-chu')->view('home.index', $home);
    }
}
