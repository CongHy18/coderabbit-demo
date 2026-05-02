<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */
namespace NASANIPermission\Middlewares;
use NASANICORE\Core\Support\Facades\Auth;
use Pecee\Http\Middleware\IMiddleware;
use Pecee\Http\Request;

class PermissionAdmin implements IMiddleware
{
    public function handle(Request $request): void
    {
        $isPermission = config('type.users.permission') ?? false;
        if (
            $isPermission &&
            !Auth::guard('admin')->user()->hasRole('Admin') &&
            request()->path() != 'admin' &&
            !request()->ajax()
        ) {
            $onePage = ['seopage', 'setting', 'static', 'extensions'];
            $permissions = Auth::guard('admin')->user()->roles()->first()->permissions()->pluck('name')->toArray();
            $permissions = array_merge($permissions, ['user.admin.tai-khoan.man', 'log.history.man']);
            $urlSegments = explode('/', preg_replace('/^admin\//', '', request()->path()));
            $com  = $urlSegments[0] ?? '';
            $act  = $urlSegments[1] ?? '';
            $type = $urlSegments[2] ?? '';

            if (in_array($com, $onePage) && $act == 'save') {
                $act = 'man';
            } else {
                if ($act == 'delete-all') $act = 'delete';
            }
            // ====== Nếu act = save ======
            if ($act === 'save') {
                $savePermission = str_replace('-', '.', $com) . '.' . $type . '.save';
                $addPermission  = str_replace('-', '.', $com) . '.' . $type . '.add';
                $editPermission = str_replace('-', '.', $com) . '.' . $type . '.edit';

                if (in_array($addPermission, $permissions) || in_array($editPermission, $permissions)) {
                    return; 
                }
                response()->redirect(url('index'));
            }
            $permission = str_replace('-', '.', $com) . '.' . $type . '.' . $act;
            if (!in_array($permission, $permissions)) {
                response()->redirect(url('index'))->send();
            }
        }
    }
}