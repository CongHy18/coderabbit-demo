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
use NASANICORE\Core\Support\Facades\View;
use Illuminate\Http\Request;
use NASANICORE\Controllers\Controller;
use NASANICORE\Core\Support\Facades\Seo;
use NASANICORE\Models\StaticModel;
use NASANICORE\Core\Support\Facades\BreadCrumbs;
use NASANICORE\Core\Support\Facades\Func;

class StaticController extends Controller
{
    public function index(Request $request)
    {
        $rowDetail = StaticModel::where('type', $this->type)->first();
        $seoPage = $rowDetail?->getSeo('static', 'save')->first();
        $seoPage['type'] = 'article';
        $titleMain =  $this->infoSeo('static', $this->type, 'title');
        $titleMain = $rowDetail['name' . $this->lang] ?: Func::getLang($titleMain);
        BreadCrumbs::setBreadcrumb(type: $this->bre, title: $titleMain);
        Seo::setSeoData($seoPage, 'news');
        return View::share('com', $this->type)->view('static.static', ['static' => $rowDetail]);
    }
}