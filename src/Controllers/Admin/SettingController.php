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
use NASANICORE\Core\Support\Facades\Flash;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Models\SettingModel;
use NASANICORE\Traits\TraitSave;
use NASANICORE\Core\Support\Facades\File;

class SettingController
{
    use TraitSave;
    private $configType;
    public function __construct()
    {
        $this->configType = json_decode(json_encode(config('type')))->setting;
    }

    public function man($com, $act, $type)
    {
        match ($type) {
            'cau-hinh' => $this->getSeting($type),
            'dieu-huong' => $this->getRedirect($type),
            'cay-view' => $this->getView($type),
            'chen-link-tu-khoa' => $this->getkeywords($type),
            default => null,
        };
    }
    protected function getRedirect($type)
    {
        $items = \NASANICORE\Models\PhotoModel::select(['link', 'link_redirect', 'numb', 'id', 'redirect'])->where('type', $type)->orderBy('id', 'desc')->paginate(10);
        $count = \NASANICORE\Models\PhotoModel::where('type', $type)->count();
        return view('setting.redirect.index', ['items' => $items ?? collect(), 'count' => $count]);
    }

     protected function getkeywords($type)
    {
        $items = \NASANICORE\Models\PhotoModel::select(['link', 'namevi', 'numb', 'id', 'redirect','redirectvi'])->where('type', $type)->orderBy('id', 'desc')->paginate(10);
        $count = \NASANICORE\Models\PhotoModel::where('type', $type)->count();
        return view('setting.keywords.index', ['items' => $items ?? collect(), 'count' => $count]);
    }

    protected function getView($type)
    {
        $items = \NASANICORE\Models\PhotoModel::select(['link', 'backlink', 'numb', 'id', 'keyword'])->where('type', $type)->orderBy('id', 'desc')->paginate(10);
        $count = \NASANICORE\Models\PhotoModel::where('type', $type)->count();
        return view('setting.view.index', ['items' => $items ?? collect(), 'count' => $count]);
    }

    public function edit($com, $act, $type, Request $request)
    {
        $id = $request->query('id');
        $item = \NASANICORE\Models\PhotoModel::find($id) ?? collect();
        if ($type == 'cay-view') {
            return view('setting.view.add', ['item' => $item]);
        } else if ($type == 'chen-link-tu-khoa') {
            return view('setting.keywords.add', ['item' => $item]);
        } else {
            return view('setting.redirect.add', ['item' => $item]);
        }
    }
    public function getSeting($type)
    {
        $item = SettingModel::select('*')->where('type', $type)->first();
        $options = json_decode($item['options'], true);
        
        return view('setting.man.add', ['item' => $item, 'options' => $options]);
    }
    public function save($com, $act, $type, Request $request): void
    {
        match ($type) {
            'cau-hinh' => $this->saveSeting($com, $act, $type, $request),
            'dieu-huong' => $this->saveRedirect($com, $act, $type, $request),
            'cay-view' => $this->saveRedirect($com, $act, $type, $request),
            'chen-link-tu-khoa' => $this->saveKeywords($com, $act, $type, $request),
            default => null,
        };
    }
    protected function saveRedirect($com, $act, $type, $request)
    {
        $data = $request->input('data');
        $id = $request->input('id');
        $data['type'] = $type;
        $data['redirect'] = (!empty($data['redirect'])) ? '302' : '301';
        if (!empty($id)) \NASANICORE\Models\PhotoModel::where('id', $id)->update($data);
        else \NASANICORE\Models\PhotoModel::create($data);
        return transfer(__('admin.capnhatdulieuthanhcong'), true, url('admin', ['com' => $com, 'act' => 'man', 'type' => $type]));
    }
    protected function saveKeywords($com, $act, $type, $request)
    {
        $data = $request->input('data');
        $id = $request->input('id');
        $data['type'] = $type;
        if (!empty($request->status)) {
            $status = '';
            foreach ($request->status as $attr_column => $attr_value) if ($attr_value != "") $status .= $attr_column . ',';
            $data['status'] = (!empty($status)) ? rtrim($status, ",") : "";
        } else {
            $data['status'] = "";
        }
        if (!empty($id)) \NASANICORE\Models\PhotoModel::where('id', $id)->update($data);
        else \NASANICORE\Models\PhotoModel::create($data);
        return transfer(__('admin.capnhatdulieuthanhcong'), true, url('admin', ['com' => $com, 'act' => 'man', 'type' => $type]));
    }
    protected function saveSeting($com, $act, $type, $request)
    {
        if (!empty($request->csrf_token)) {
            $response = array();
            $setting = SettingModel::where('type', $type)->first();
            $options = json_decode($setting['options'], true);
            $data = (!empty($request->data)) ? $request->data : null;
            $datafile = (!empty($request->datafile)) ? $request->datafile : null;
            $firewall =  (!empty($request->firewall)) ? $request->firewall : null;
            if (!empty($datafile)) {
                foreach ($datafile as $k => $value) {
                    $myfile = fopen("src/Lang/" . $k . "/web.json", "w");
                    $txt = $value;
                    fwrite($myfile, $txt);
                    fclose($myfile);
                }
            }
            if (!empty($firewall)) {
                $myfile = fopen('upload/file/firewall.json', "w");
                fwrite($myfile, $firewall);
                fclose($myfile);
            }

            if ($data) {
                foreach ($data as $column => $value) {
                    if (is_array($value)) {
                        foreach ($value as $k2 => $v2) {
                            if ($k2 == 'coords_iframe') {
                                $options[$k2] = Func::sanitize($v2, 'iframe');
                            } else $options[$k2] = $v2;
                        }
                        $data[$column] = json_encode($options);
                    } else {
                        if ($column == 'mastertool') {
                            $data[$column] = htmlspecialchars(Func::sanitize($value, 'meta'));
                        } else if (in_array($column, array('headjs', 'bodyjs', 'analytics'))) {
                            $data[$column] = htmlspecialchars(Func::sanitize($value, 'script'));
                        } else {
                            $data[$column] = htmlspecialchars(Func::sanitize($value));
                        }
                        $data['security'] = (!empty($data['security'])) ? 1 : 0;
                    }
                }
            }
            unset($data['firewall']);
            if (!empty($this->configType->$type->seo)) $dataSeo = $this->getSeo($request);
            if (!empty($response)) {
                if (!empty($data)) {
                    foreach ($data as $k => $v) {
                        if (!empty($v)) Flash::set($k, $v);
                    }
                }
                if (!empty($dataSeo)) {
                    foreach ($dataSeo as $k => $v) {
                        if (!empty($v)) Flash::set($k, $v);
                    }
                }
                $response['status'] = 'danger';
                $message = base64_encode(json_encode($response));
                Flash::set('message', $message);
                response()->redirect(linkReferer());
            }
            if (!empty($setting)) {
                if (SettingModel::where('type', $type)->update($data)) {
                    $id = $setting['id'];
                    /* LOG */
                    $this->log('Update Setting',$data,SettingModel::class); 
                    if (!empty($this->configType->$type->seo)) $this->insertSeo($com, $act, $type, $id, $dataSeo);
                    return transfer(__('admin.capnhatdulieuthanhcong'), true, url('admin', ['com' => $com, 'act' => 'man', 'type' => $type]));
                } else return transfer(__('admin.capnhatdulieuthatbai'), false, linkReferer());
            } else {
                $itemSave = SettingModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* LOG */
                    $this->log('create Setting',$data,SettingModel::class); 
                    if (!empty($this->configType->$type->seo)) $this->insertSeo($com, $act, $type, $id_insert, $dataSeo);
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type]));
                } else response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type]));
            }
        }
    }
    public function delete($com, $act, $type, Request $request)
    {
        if (!empty($request->id)) {
            $id = $request->id;
            \NASANICORE\Models\PhotoModel::where('id', $id)->delete();
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);
            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                \NASANICORE\Models\PhotoModel::where('id', $id)->delete();
            }
        }
        response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type]));
    }
}
