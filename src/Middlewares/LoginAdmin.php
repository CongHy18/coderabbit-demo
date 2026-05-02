<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Middlewares;

use NASANICORE\Core\Support\Facades\Auth;
use Pecee\Http\Middleware\IMiddleware;
use Pecee\Http\Request;
use Illuminate\Support\Str;
use NASANICORE\Core\Support\Facades\Translator;
class LoginAdmin implements IMiddleware
{
    public function handle(Request $request): void
    {
        $langadmin = session()->get('locale-admin')??config('app.lang_default');
        Translator::setLocale($langadmin);
    	$path_admin_array = explode('/',Str::after(config('app.admin_prefix'),'/'));
        $path_admin = end($path_admin_array);
        if($request->getUrl()->getPath() != (config('app.admin_prefix').'/user/logout/') && Auth::guard('admin')->checkRemember()) return;
        if (!Auth::guard('admin')->check() && $request->getUrl()->getPath() != substr(config('app.site_path'), 0, -1).'/'.$path_admin.'/user/login/' && (Auth::guard('admin')->checkRemember() == false)) {
            response()->redirect(url('loginAdmin'));
        }
    }
}