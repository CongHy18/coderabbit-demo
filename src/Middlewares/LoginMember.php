<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.1 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Middlewares;

use NASANICORE\Core\Support\Facades\Auth;
use Pecee\Http\Middleware\IMiddleware;
use Pecee\Http\Request;
use Illuminate\Support\Str;

class LoginMember implements IMiddleware
{
    public function handle(Request $request): void
    {
        if (!Auth::guard('member')->check() && !Auth::guard('member')->checkRemember()) {
            session()->set('lastUrl', linkReferer());
            response()->redirect(url('member.login'));
        }
    }
}
