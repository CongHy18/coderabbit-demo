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

use Illuminate\Http\Request;
use NASANICORE\Controllers\Controller;
use NASANICORE\Models\SlugModel;
use NASANICORE\Core\Routing\NASANIRouter;

class SlugController extends Controller
{
    public function handle($slug, Request $request)
    {
        $lang = $this->lang;
        if (!empty($slug)) {
            $query = SlugModel::select('*')->where(function ($query) use ($slug, $lang) {
                $query->orWhere('slug' . $lang, $slug);
            });
            $check = $query->first();

            if (!empty($check)) {
                $query_date = $check['model']::select('id', 'status')->where('id', $check['id_parent'])->whereRaw("FIND_IN_SET(?,status)", ['hienthi']);
                if (empty(Request()->preview)) $query_date->datePublish();
                $checkDate = $query_date->first();
            }
            if (!empty($check) && !empty($checkDate) && !empty($check->getStatus($check['model'])->first()->id)) {
                $method = !empty(explode('-', $check['com'])[1]) ? explode('-', $check['com'])[1] : 'detail';
                $controller = new ($check['controller']);
                return $controller->$method($slug, $request);
            } else {
                NASANIRouter::response()->httpCode(404);
                view('error.notfound', []);
            }
        }
    }
}
