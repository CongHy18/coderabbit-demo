<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Controllers;
use NASANICORE\Core\Routing\NASANIController;
use NASANICORE\Core\Support\Facades\Seo;
use NASANICORE\Models\SeoPageModel;
use NASANICORE\Models\SlugModel;

class Controller extends NASANIController
{
    protected string $lang;
    protected string $slug;
    protected string $bre;
    protected string $seolang;
    protected ?string $type;
    public function __construct()
    {
        $this->bre = PeceeRequest()->getLoadedRoute()->getName();
        $this->lang = session()->get('locale') ?? 'vi';
        $this->seolang = app()->getSeoLang();
        $amptrue = request()->segment(1);
        if ($amptrue == 'amp')
            $this->type = (config('app.langconfig') === 'link') ? (request()->segment(3) ?? 'trang-chu') : (request()->segment(2) ?? 'trang-chu');
        else
            $this->type = (config('app.langconfig') === 'link') ? (request()->segment(2) ?? 'trang-chu') : (request()->segment(1) ?? 'trang-chu');
        $this->type = (config('app.langconfig') == 'link' && session()->get('locale') == config('app.lang_default')) ? request()->segment(1) : $this->type;
        // 2 NGON NGU TRO LEN
        $slug_vi_en = config('app.slugs');
        if (count($slug_vi_en) > 1 && $this->type != 'trang-chu') {
            $getgrouptype = PeceeRequest()->getLoadedRoute()->getGroup()->toArray();
            $this->type = $getgrouptype['type'] ?? 'trang-chu';
        }
    
    }
    public function seoPage($titleMain = '', $type = null): void
    {
        $seoPage = SeoPageModel::select('*')
            ->where('type', $this->type)
            ->first();
        $seoPage['title' . $this->lang] = $seoPage['title' . $this->lang] ?? $titleMain;
        $seoPage['type'] = $type ?? 'website';
        Seo::setSeoData($seoPage, 'seopage', 'seopage');
    }
    public function infoSeo($com = '', $type = '', ...$field)
    {
        return config('type.' . $com . '.' . $type . '.website.' . implode('.', $field)) ?? [];
    }
}