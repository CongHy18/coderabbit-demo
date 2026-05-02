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
use NASANICORE\Models\GalleryModel;
use NASANICORE\Models\StaticModel;
use NASANICORE\Traits\TraitSave;

class StaticController
{
    use TraitSave;
    private $configType;
    public function __construct()
    {
        $this->configType = json_decode(json_encode(config('type')))->static;
    }
    public function man($com, $act, $type, Request $request)
    {
        $item = StaticModel::select('*')
            ->where('type', $type)
            ->first();
        $options2 = $item['options2'] ?? [];

        if (!empty($item) && !empty($this->configType->$type->gallery)) {
            $gallery = GalleryModel::select('*')
                ->where('com', $com)
                ->where('type', $type)
                ->where('type_parent', $type)
                ->where('id_parent', $item['id'])
                ->orderBy('numb', 'asc')
                ->get();
        }

        return view('static.man.add', ['item' => $item, 'gallery' => $gallery ?? [], 'options2' => $options2]);
    }

    public function save($com, $act, $type, Request $request)
    {
        if (!empty($request->csrf_token)) {
            /* Post dữ liệu */
            $message = '';
            $response = array();
            $static = StaticModel::select('id')->where('type', $type)->first();
            $data = (!empty($request->data)) ? $request->data : null;
            if ($data) {
                foreach ($data as $column => $value) {
                    if (is_array($value) && $column == 'options2') {
                        foreach ($value as $k2 => $v2) {
                            $options2[$k2] = htmlspecialchars($v2);
                        }
                        $data[$column] = $options2;
                    } else {
                        if (strpos($column, 'content') !== false || strpos($column, 'desc') !== false) {
                            $data[$column] = htmlspecialchars(Func::sanitize($value, 'iframe'));
                        } else {
                            $data[$column] = htmlspecialchars(Func::sanitize($value));
                        }
                    }
                }
                if (!empty($request->status)) {
                    $status = '';
                    foreach ($request->status as $attr_column => $attr_value) if ($attr_value != "") $status .= $attr_column . ',';
                    $data['status'] = (!empty($status)) ? rtrim($status, ",") : "";
                } else {
                    $data['status'] = "";
                }
                $data['type'] = $type;
            }

            /* Post seo */
            if (!empty($this->configType->$type->seo)) {
                $dataSeo = $this->getSeo($request);
            }
            if (!empty($response)) {
                /* Flash data */
                if (!empty($data)) {
                    foreach ($data as $k => $v) {
                        if (!empty($v)) {
                            Flash::set($k, $v);
                        }
                    }
                }
                if (!empty($dataSeo)) {
                    foreach ($dataSeo as $k => $v) {
                        if (!empty($v)) {
                            Flash::set($k, $v);
                        }
                    }
                }
                /* Errors */
                $response['status'] = 'danger';
                $message = base64_encode(json_encode($response));
                Flash::set('message', $message);
                response()->redirect(linkReferer());
            }

            if (!empty($static)) {
                $data['date_updated'] = time();
                if (StaticModel::where('type', $type)->update($data)) {
                    $id = $static['id'];
                    /* LOG */
                    $this->log('Create Static',$data,StaticModel::class);
                    /* Options2 */
                    if (!empty($this->configType->$type->options2)) {
                        foreach ($this->configType->$type->options2 as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            if (!empty($file) && class_exists(StaticModel::class)) {
                                $photoUpdate = array();
                                $filename =  Func::nameImg($file->getClientOriginalName());
                                if ($file->storeAs('file', $filename)) {
                                    $row = StaticModel::select('options2')->where('id', $id)->first();
                                    $row_options2 = $row['options2'] ?? [];
                                    $row_options2[$key] = $filename;
                                    $photoUpdate['options2'] = $row_options2;
                                    StaticModel::where('id', $id)->update($photoUpdate);
                                    unset($photoUpdate);
                                }
                            }
                        }
                    }
                    /* IMAGE */
                    if (!empty($this->configType->$type->images)) {
                        foreach ($this->configType->$type->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(StaticModel::class, $request, $file, $cropFile, $id, 'news', $key);
                            } else {
                                $this->insertImge(StaticModel::class, $request, $file, $id, 'news', $key);
                            }
                        }
                    }
                    if (!empty($this->configType->$type->gallery)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id, $com, $type, $type, 'news');
                    }
                    if (!empty($this->configType->$type->seo)) {
                        $this->insertSeo($com, $act, $type, $id, $dataSeo);
                    }
                    return transfer(__('admin.capnhatdulieuthanhcong'), true, url('admin', ['com' => $com, 'act' => 'man', 'type' => $type]));
                } else {
                    return transfer(__('admin.capnhatdulieuthatbai'), true, linkReferer());
                }
            } else {
                $data['date_created'] = time();
                $itemSave = StaticModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* LOG */
                    $this->log('Create Static',$data,StaticModel::class);
                    /* Options2 */
                    if (!empty($this->configType->$type->options2)) {
                        foreach ($this->configType->$type->options2 as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            if (!empty($file) && class_exists(StaticModel::class)) {
                                $photoUpdate = array();
                                $filename =  Func::nameImg($file->getClientOriginalName());
                                if ($file->storeAs('file', $filename)) {
                                    $row = StaticModel::select('options2')->where('id', $id_insert)->first();
                                    $row_options2 = $row['options2'] ?? [];
                                    $row_options2[$key] = $filename;
                                    $photoUpdate['options2'] = $row_options2;
                                    StaticModel::where('id', $id_insert)->update($photoUpdate);
                                    unset($photoUpdate);
                                }
                            }
                        }
                    }
                    /* IMAGE */
                    if (!empty($this->configType->$type->images)) {
                        foreach ($this->configType->$type->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(StaticModel::class, $request, $file, $cropFile, $id_insert, 'news', $key);
                            } else {
                                $this->insertImge(StaticModel::class, $request, $file, $id_insert, 'news', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->gallery)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id_insert, $com, $type, $type, 'news');
                    }
                    /* SEO */
                    if (!empty($this->configType->$type->seo)) {
                        $this->insertSeo($com, $act, $type, $id_insert, $dataSeo);
                    }
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type]));
                } else {
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type]));
                }
            }
        }
    }
}