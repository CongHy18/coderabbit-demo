<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Controllers\Web;

use NASANICORE\Core\Support\Facades\View;
use Illuminate\Http\Request;
use NASANICORE\Controllers\Controller;
use NASANICORE\Models\PhotoModel;
use NASANICORE\Core\Support\Facades\BreadCrumbs;

class PhotoController extends Controller
{
    public function album(Request $request)
    {
        $photo = PhotoModel::select('*')
            ->where('type', $this->type)
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $titleMain =  __('web.album');
        BreadCrumbs::setBreadcrumb(type: $this->type, title: $titleMain);
        $this->seoPage($titleMain, $this->infoSeo('photo', $this->type, 'type', 'index'));

        return View::share(['com' => $this->type])->view('news.albumPhoto', compact('photo', 'titleMain'));
    }

    public function video(Request $request)
    {
        $photo = PhotoModel::select('id', 'name' . $this->lang, 'photo', 'link', 'type')
            ->where('type', $this->type)
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $titleMain =  __('web.video');
        BreadCrumbs::setBreadcrumb(type: $this->type, title: $titleMain);
        $this->seoPage($titleMain, $this->infoSeo('photo', $this->type, 'type', 'index'));

        return View::share(['com' => $this->type])->view('news.video', compact('photo', 'titleMain'));
    }
}
