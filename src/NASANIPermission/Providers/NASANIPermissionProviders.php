<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NASANIPermission\Providers;

use NASANICORE\Core\ServiceProvider;
use NASANICORE\Core\Support\Facades\Auth;

class NASANIPermissionProviders extends ServiceProvider
{
    protected $defer = true;
    public function boot(): void {
        if(request()->segment(1)=='admin'){
            if(Auth::guard('admin')->check() && !Auth::guard('admin')->user()->hasRole('Admin') && config('type.users.permission')){
                $permissions = Auth::guard('admin')->user()->roles()->first()->permissions()->pluck('name')->toArray();
                app()->make('view')->setCanFunction(function($action, $subject = null) use ($permissions) {
                    if(in_array($action,$permissions)) return true;
                    return false;
                });
            }
        }
    }
    public function register(): void {}
}