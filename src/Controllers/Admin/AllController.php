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
use NASANICORE\Models\SettingModel;
use NASANICORE\Models\PhotoModel;
use NASANICORE\Core\Support\Facades\Auth;
use Illuminate\Support\Str;

class AllController
{
    function composer($view)
    {
        $configMan = '';
        $upload = json_decode(json_encode(config('upload')));
        $configType = json_decode(json_encode(config('type')));
        $path_admin_array = explode('/', Str::after(config('app.admin_prefix'), '/'));
        $admin_path = end($path_admin_array);
        $urlSegments = explode('/', preg_replace('/^' . preg_quote($admin_path, '/') . '\//', '', request()->path()));
        $com = $urlSegments[0] ?? '';
        $act = $urlSegments[1] ?? '';
        $type = $urlSegments[2] ?? '';
        $comList = $com ? explode('-', $com) : [];
        $tb = $comList[0] ?? '';
        $kind = $comList[1] ?? '';
        $page = request()->query('page') ?? 1;
        $id = request()->query('id') ?? 0;
        if (!empty($tb) && !empty($type)) {
            $configMan = $configType->{$tb}->{$type} ?? [];
        }
        $photos = PhotoModel::select('photo', 'namevi', 'link', 'type')
            ->whereIn('type', ['logo', 'mangxahoi'])
            ->whereRaw("FIND_IN_SET(?, status)", ['hienthi'])
            ->get();
        $logoPhoto = $photos->where('type', 'logo')->first();
        $social = $photos->where('type', 'mangxahoi');
        $setting = SettingModel::select('*')->first();
        $optSetting = json_decode($setting['options'], true);
        if (!empty(config('type.users.permission')) && !empty(Auth::guard('admin')->check())) {
            $permissions = Auth::guard('admin')->user()->roles()->first()?->permissions()->pluck('name')->toArray();
        }
        $langadmin = session()->get('locale-admin')??'vi';
        $slugadmin = (count(config('app.slugs'))>1)? 'slug'.$langadmin:'slugvi';
        $view->share(['admin_path' => $admin_path, 'upload' => $upload, 'configType' => $configType, 'page' => $page, 'id' => $id, 'com' => $com, 'act' => $act, 'type' => $type, 'kind' => $kind, 'tb' => $tb, 'configMan' => $configMan, 'logo' => $logoPhoto, 'social' => $social, 'setting' => $setting, 'optSetting' => $optSetting, 'permissions' => $permissions ?? [], 'langadmin' => $langadmin, 'slugadmin' => $slugadmin]);
    }
}