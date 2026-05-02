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

use Pecee\Http\Middleware\IMiddleware;
use Pecee\Http\Request;

class CheckRedirect implements IMiddleware
{
    public function handle(Request $request): void
    {
        $scheme = $request->getUrl()->getScheme() ?? 'http';
        $host = $request->getHost();
        $path = $request->getUrl()->getPath();

        // Tạo URL hiện tại cần kiểm tra
        $currentUrl = trim("{$scheme}://{$host}{$path}", '/');
        $currentFullUrl = "{$scheme}://{$host}{$path}";

        // Truy vấn kiểm tra điều hướng
        $redirectEntry = \NASANICORE\Models\PhotoModel::select(['link', 'link_redirect', 'redirect'])
            ->where(function ($query) use ($currentUrl, $currentFullUrl) {
                $query->where('link', $currentUrl)
                    ->orWhere('link', $currentFullUrl);
            })
            ->where('link_redirect', '!=', $currentUrl)
            ->where('type', 'dieu-huong')
            ->first();


        // Nếu có bản ghi redirect, thực hiện chuyển hướng
        if (!empty($redirectEntry)) {
            response()->redirect($redirectEntry['link_redirect'], (int)$redirectEntry['redirect']);
        }
    }
}
