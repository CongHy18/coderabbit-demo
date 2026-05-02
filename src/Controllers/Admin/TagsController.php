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
use NASANICORE\Core\Support\Facades\File;
use NASANICORE\Core\Support\Facades\Flash;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Models\GalleryModel;
use NASANICORE\Models\SeoModel;
use NASANICORE\Models\SlugModel;
use NASANICORE\Models\TagsModel;
use NASANICORE\Traits\TraitSave;

class TagsController
{
    use TraitSave;
    private $configType;
    private $upload;
    private $locale;
    public function __construct()
    {
        $this->configType = json_decode(json_encode(config('type')))->tags;
        $this->locale = (count(config('app.slugs'))>1)? session()->get('locale-admin')??'vi':'vi';
    }

    public function man($com, $act, $type, Request $request)
    {
        if ($request->isMethod('get') && !empty($request->keyword)) {
            $keyword = $request->keyword;
        }
        $query = TagsModel::select('id', 'name'.$this->locale, 'photo', 'desc'.$this->locale, 'slug'.$this->locale, 'status', 'numb')
            ->where('type', $type);
        if (!empty($keyword)) $query->where('name'.$this->locale, 'like', '%' . $keyword . '%');
        $items = $query->orderBy('numb', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10);
       
        return view('tags.man.man', ['items' => $items]);
    }

    public function edit($com, $act, $type, Request $request)
    {
        $id = $request->id;
        $item = '';
        if (!empty($id)) {
            $item = TagsModel::select('*')
                ->where('type', $type)
                ->where('id', $id)
                ->orderBy('numb', 'asc')
                ->first();
        }
        return view('tags.man.add', ['item' => $item]);
    }

    public function save($com, $act, $type, Request $request)
    {
        if (!empty($request->csrf_token)) {
            /* Post dữ liệu */
            $message = '';
            $response = array();
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $data = (!empty($request->data)) ? $request->data : null;
            $buildSchema = (!empty($_POST['build-schema'])) ? true : false;
            $dataSchema = (!empty($_POST['dataSchema'])) ? $_POST['dataSchema'] : array();
            if ($data) {
                foreach ($data as $column => $value) {
                    if (strpos($column, 'content') !== false || strpos($column, 'desc') !== false) {
                        $data[$column] = htmlspecialchars(Func::sanitize($value, 'iframe'));
                    } else {
                        $data[$column] = htmlspecialchars(Func::sanitize($value));
                    }
                }

                if (!empty($request->status)) {
                    $status = '';
                    foreach ($request->status as $attr_column => $attr_value) if ($attr_value != "") $status .= $attr_column . ',';
                    $data['status'] = (!empty($status)) ? rtrim($status, ",") : "";
                } else {
                    $data['status'] = "";
                }

                if (!empty($this->configType->$type->slug)) {
                    foreach (config('app.slugs') as $k => $v) {
                        if (!empty($request->{'slug' . $k})) $data['slug' . $k] = Func::changeTitle(htmlspecialchars($request->{'slug' . $k}));
                        else $data['slug' . $k] = (!empty($data['name' . $k])) ? Func::changeTitle($data['name' . $k]) : '';
                    }
                }

                $data['type'] = $type;
            }
            /* Post seo */
            if (!empty($this->configType->$type->seo)) {
                $dataSeo = $this->getSeo($request);
            }
            if (!empty($this->configType->$type->slug)) {
                foreach (config('app.slugs') as $k => $v) {
                    $dataSlug = array();
                    $dataSlug['slug'] = $data['slug' . $k];
                    $dataSlug['id'] = $id;
                    $dataSlug['copy'] = false;
                    $checkSlug = Func::checkSlug($dataSlug);

                    if ($checkSlug == 'exist') {
                        $response['messages'][] = __('admin.duongdandatontai');
                    } else if ($checkSlug == 'empty') {
                        $response['messages'][] = __('admin.duongdankhongduoctrong');
                    }
                    unset($dataSlug);
                }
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

            if ($id) {
                $data['date_updated'] = time();
                if (TagsModel::where('id', $id)->where('type', $type)->update($data)) {
                    /* LOG */
                    $this->log('Update Tags',$data,TagsModel::class);
                    /* IMAGE */
                    if (!empty($this->configType->$type->images)) {
                        foreach ($this->configType->$type->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(TagsModel::class, $request, $file, $cropFile, $id, 'product', $key);
                            } else {
                                $this->insertImge(TagsModel::class, $request, $file, $id, 'product', $key);
                            }
                        }
                    }


                    /* ALBUM */
                    if (!empty($this->configType->$type->gallery)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id, $com, $type, $type);
                    }
                    /* SEO */
                    if (!empty($this->configType->$type->seo)) {
                        $this->insertSeo($com, $act, $type, $id, $dataSeo);
                    }
                    /* SLUG */
                    if (!empty($this->configType->$type->slug)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id, $dataSlug);
                    }
                    return transfer(__('admin.capnhatdulieuthanhcong'), true, url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
                } else {
                    return transfer(__('admin.capnhatdulieuthatbai'), false, linkReferer());
                }
            } else {
                $data['date_created'] = time();
                $itemSave = TagsModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* LOG */
                    $this->log('Create Tags',$data,TagsModel::class);
                    /* IMAGE */
                    if (!empty($this->configType->$type->images)) {
                        foreach ($this->configType->$type->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(TagsModel::class, $request, $file, $cropFile, $id_insert, 'product', $key);
                            } else {
                                $this->insertImge(TagsModel::class, $request, $file, $id_insert, 'product', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->gallery)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id_insert, $com, $type, $type);
                    }
                    /* SEO */
                    if (!empty($this->configType->$type->seo)) {
                        $this->insertSeo($com, $act, $type, $id_insert, $dataSeo);
                    }
                    /* SLUG */
                    if (!empty($this->configType->$type->slug)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id_insert, $dataSlug);
                    }
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
                } else {
                    return transfer(__('admin.themdulieuthatbai'), false, linkReferer());
                }
            }
        }
    }

    public function delete($com, $act, $type, Request $request)
    {
        if (!empty($request->id)) {
            $id = $request->id;
            $row = TagsModel::select('*')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                /* LOG */
                $this->log('Delete Tags',$row,TagsModel::class);
                TagsModel::where('id', $id)->delete();
            }
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);
            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = TagsModel::select('*')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    /* LOG */
                    $this->log('Delete Tags',$row,TagsModel::class);
                    TagsModel::where('id', $id)->delete();
                }
            }
        }
        response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
    }
}