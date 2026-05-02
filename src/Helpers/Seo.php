<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Helpers;
use Illuminate\Support\Arr;
use NASANICORE\Core\Singleton;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Models\SeoModel;
use NASANICORE\Core\Support\Facades\File;
use DB;
class Seo
{
    use Singleton;
    private $d;
    private $data;
    protected $seolang;
    protected $lang;
    public function __construct() {
        $this->seolang = app()->getSeoLang();
        $this->lang = session()->get('locale');
    }

    public function set($key = '', $value = '') {
        if (!empty($key) && !empty($value)) {
            $this->data[$key] = $value;
        }
    }
    public function get($key): string {
        return $this->data[$key]??'';
    }
    public function getOnDB($id = 0, $com = '', $act = '', $type = ''){
        if ($id || $act == 'update') {
            if ($id) return SeoModel::where('id_parent', $id)->where('com', $com)->where('act', $act)->where('type', $type)->first();
            else return SeoModel::where('com', $com)->where('act', $act)->where('type', $type)->first();
        }
    }
    public function setSeoData($seoPage,$path='seopage',$table='seo'){
        if (!empty($seoPage)) {
            $meta = (!empty($seoPage['meta']))?json_decode($seoPage['meta'], true):[];
            if (!empty($meta) && $meta['metaindex'] == 'index') $meta['metaindex'] = $meta['metaindex'] . ',follow,noodp';
            else if(empty($meta)) {
                $meta['metaindex'] = 'index,follow,noodp';$meta['metaorder'] ='';
            }
            $this->set('meta', rtrim(Arr::join([$meta['metaindex'], ($meta['metaorder']??[])], ','),','));
            $this->set('h1', $seoPage['title'.$this->lang]??'');
            $this->set('type', $seoPage['type']);
            $this->set('schema', $seoPage['schema'.$this->seolang]??'');
            $this->set('title', $seoPage['title'.$this->seolang]??'');
            $this->set('keywords', $seoPage['keywords'. $this->seolang]??'');
            $this->set('description', $seoPage['description' . $this->seolang]??'');
            $this->set('url',request()->url());
            $imgJson = (!empty($seoPage['base_options'])) ? json_decode($seoPage['base_options'], true) : null;
            if (!empty($seoPage['photo']) && File::exists(upload_path_photo($seoPage['photo']))) {
                if (empty($imgJson) || ($imgJson['p'] != $seoPage['photo'])) {
                    $imgJson = Func::getImgSize($seoPage['photo'],upload_path_photo($seoPage['photo']));
                    $this->updateSeoDB(json_encode($imgJson), $table, $seoPage['id']);
                }
                if (!empty($imgJson)) {
                    $this->set('photo', assets_photo($imgJson['w'].'x'.$imgJson['h'].'x1',$seoPage['photo'],'thumbs'));
                    $this->set('photo:width', $imgJson['w']);
                    $this->set('photo:height', $imgJson['h']);
                    $this->set('photo:type', $imgJson['m']);
                }
            }
        }
    }
    public function updateSeoDB($json = '', $table = '', $id = 0){
        return DB::table($table)->where('id', $id)->update(['options' => $json]);
    }
    static public function listCriteria($key = '') {
        $listCriteria = [
            'keywordNotUsed' => __('admin.dattukhoataptrungchonoidungnay'),
            'keywordInTitle' => __('admin.themtukhoachinhvaotieudeseo'),
            'titleStartWithKeyword' => __('admin.sudungtukhoachinhgandautieudeseo'),
            'lengthTitle' => __('admin.tieudebaivietlonhon40nhohon70'),
            'keywordInMetaDescription' => __('admin.themtukhoataptrungvaometadescription'),
            'lengthMetaDescription' => __('admin.metadescription155den160'),
            'keywordInPermalink' => __('admin.sudungtukhoachinhtrongurl'),
            'lengthPermalink' => __('admin.urlkhongkhadungthemurlngan'),
            'keywordIn10Percent' => __('admin.sudungtukhoachinhodaucontent'),
            'keywordInContent' => __('admin.sudungtukhoachinhtrongcontent'),
            'lengthContent' => __('admin.content600den2500tu'),
            'linksHasInternal' => __('admin.themlinknoibo'),
            'keywordInSubheadings' => __('admin.tukhoachinhtrongh2h3h4'),
            'keywordInImageAlt' => __('admin.tukhoaaltimage'),
            'keywordDensity' => __('admin.matdotukhoa1phantram'),
            'contentHasShortParagraphs' => __('admin.doanvannganux'),
            'contentHasAssets' => __('admin.themhinhanhchocontent'),
        ];
        if(!empty($key)) return Arr::get($listCriteria, $key);
        return $listCriteria;
    }
}
