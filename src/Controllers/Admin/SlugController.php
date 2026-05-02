<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Controllers\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use NASANICORE\Core\Routing\NASANIRouter;
class SlugController
{
    public function handle($com, $act, $type, Request $request)
    {
        $path_admin_array = explode('/',Str::after(config('app.admin_prefix'),'/'));
        $admin_base = end($path_admin_array);
        if ($request->is($admin_base.'/*')) {
            $path = explode('/', $request->path());
            $controllerName = '\NASANICORE\Controllers\Admin\\' . ucfirst(explode('-', $path[1])[0]) . 'Controller';
            if(!class_exists($controllerName)){
                NASANIRouter::response()->httpCode(404);
                return view('error.notfound', []);
            }
            $controller = new ($controllerName);
            if ($act == 'delete' || $act == 'save'){
                deleteOldThumbnails('caches/@');
            }
            if ($act == 'add') { $act = 'edit'; }
            $man = (!empty($path[1])) ? explode('-', $path[1]) : '';
            $method = $act . (!empty($man[1]) ? ucfirst($man[1]) : '');
            return $controller->$method($com, $act, $type, $request);
        }
    }
}