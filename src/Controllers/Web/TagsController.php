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
use NASANICORE\Models\TagsModel;
use NASANICORE\Models\ProductModel;
use NASANICORE\Models\ProductTagsModel;
use NASANICORE\Core\Support\Facades\BreadCrumbs;
use Func;

class TagsController extends Controller
{
    public function detail($slug)
    {
        $rowTags = TagsModel::select('name' . $this->lang, 'desc' . $this->lang, 'type', 'id')
            ->where('slug' . $this->lang, $slug)
            ->first();
        $com = 'tags';
        $template = '';
        $this->type =  $rowTags->type;
        $titleMain = $rowTags['name' . $this->lang];
        BreadCrumbs::setBreadcrumb(list: $rowTags);
        $seoPage = $rowTags->getSeo('tags', 'save')->first();
        $seoPage['type'] = $this->infoSeo('tags', $this->type, 'type', 'index');
        Seo::setSeoData($seoPage, 'tags', 'seo');
        if ($rowTags['type'] == 'mua-ban' || $rowTags['type'] == 'cho-thue') {
            $product = $rowTags->products()->paginate(12);
            return View::share(['com' => $this->type])->view('product.product', compact('product', 'titleMain', 'com', 'template'));
        } else {
            $news = $rowTags->news()->paginate(12);
            return view('news.news', compact('news', 'titleMain', 'com', 'template'));
        }
    }
}
