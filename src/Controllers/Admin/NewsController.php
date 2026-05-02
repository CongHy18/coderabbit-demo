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
use Carbon\Carbon;
use Illuminate\Http\Request;
use NASANICORE\Core\Support\Facades\File;
use NASANICORE\Core\Support\Facades\Flash;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Models\GalleryModel;
use NASANICORE\Models\NewsCatModel;
use NASANICORE\Models\NewsItemModel;
use NASANICORE\Models\NewsListModel;
use NASANICORE\Models\NewsModel;
use NASANICORE\Models\NewsSubModel;
use NASANICORE\Models\NewsTagsModel;
use NASANICORE\Models\SeoModel;
use NASANICORE\Models\SlugModel;
use NASANICORE\Traits\TraitSave;

class NewsController
{
    use TraitSave;
    private $configType;
    private $upload;
    private $locale;
    public function __construct()
    {
        $this->configType = json_decode(json_encode(config('type')))->news;
        $this->locale = (count(config('app.slugs'))>1)? session()->get('locale-admin')??'vi':'vi';
    }

    /* List */
    public function manList($com, $act, $type, Request $request)
    {

        if ($request->isMethod('get') && !empty($request->keyword)) {
            $keyword = $request->keyword;
        }

        $query = NewsListModel::select('id', 'name'.$this->locale, 'photo', 'desc'.$this->locale, 'slug'.$this->locale, 'status', 'numb')
            ->where('type', $type);
        if (!empty($keyword)) $query->where('name'.$this->locale, 'like', '%' . $keyword . '%');
        $items = $query
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10);
        return view('news.list.man', ['items' => $items]);
    }

    public function editList($com, $act, $type, Request $request)
    {
        $id = $request->id;
        $item = [];
        $gallery = [];
        if (!empty($id)) {
            $item = NewsListModel::select('*')
                ->where('type', $type)
                ->where('id', $id)
                ->orderBy('numb', 'asc')
                ->first();
        }
        if (!empty($this->configType->$type->categories->list->gallery_categories)) {
            $gallery = GalleryModel::select('*')
                ->where('com', $com)
                ->where('type', $type)
                ->where('type_parent', $type)
                ->where('id_parent', $id)
                ->orderBy('numb', 'asc')
                ->get();
        }
        return view('news.list.add', ['item' => $item, 'gallery' => $gallery]);
    }


    public function saveList($com, $act, $type, Request $request)
    {
        if (!empty($request->csrf_token)) {
            /* Post dữ liệu */
            $message = '';
            $response = array();
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $data = (!empty($request->data)) ? $request->data : null;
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
                if (!empty($this->configType->$type->categories->list->slug_categories)) {
                    foreach (config('app.slugs') as $k => $v) {
                        if (!empty($request->{'slug' . $k})) $data['slug' . $k] = Func::changeTitle(htmlspecialchars($request->{'slug' . $k}));
                        else $data['slug' . $k] = (!empty($data['name' . $k])) ? Func::changeTitle($data['name' . $k]) : '';
                    }
                }
                $data['type'] = $type;
            }

            /* Post seo */
            if (!empty($this->configType->$type->categories->list->seo_categories)) {
                $dataSeo = $this->getSeo($request);
            }

            if (!empty($this->configType->$type->categories->list->slug_categories)) {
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
                if (NewsListModel::where('id', $id)->where('type', $type)->update($data)) {
                    /* LOG */
                    $this->log('Update News',$data,NewsListModel::class); 
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->list->images)) {
                        foreach ($this->configType->$type->categories->list->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(NewsListModel::class, $request, $file, $cropFile, $id, 'news', $key);
                            } else {
                                $this->insertImge(NewsListModel::class, $request, $file, $id, 'news', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->list->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id, $com, $type, $type);
                    }
                    /* SEO */
                    if (!empty($this->configType->$type->categories->list->seo_categories)) {
                        $this->insertSeo($com, $act, $type, $id, $dataSeo);
                    }
                    /* SLUG */
                    if (!empty($this->configType->$type->categories->list->slug_categories)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id, $dataSlug);
                    }
                    return $this->linkRequest($com, $act, $type, $id, $request);
                } else {
                    return transfer(__('admin.capnhatdulieuthatbai'), true, linkReferer());
                }
            } else {
                $data['date_created'] = time();
                $itemSave = NewsListModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* LOG */
                    $this->log('Create News',$data,NewsListModel::class); 
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->list->images)) {
                        foreach ($this->configType->$type->categories->list->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(NewsListModel::class, $request, $file, $cropFile, $id_insert, 'news', $key);
                            } else {
                                $this->insertImge(NewsListModel::class, $request, $file, $id_insert, 'news', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->list->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id_insert, $com, $type, $type);
                    }
                    /* SEO */
                    if (!empty($this->configType->$type->categories->list->seo_categories)) {
                        $this->insertSeo($com, $act, $type, $id_insert, $dataSeo);
                    }
                    /* SLUG */
                    if (!empty($this->configType->$type->categories->list->slug_categories)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id_insert, $dataSlug);
                    }
                    return $this->linkRequest($com, $act, $type, $id_insert, $request);
                } else {
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
                }
            }
        }
    }

    public function deleteList($com, $act, $type, Request $request)
    {
        if (!empty($request->id)) {
            $id = $request->id;
            $row = NewsListModel::select('*')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                /* LOG */
                $this->log('Delete News',$row,NewsListModel::class); 
                NewsListModel::where('id', $id)->delete();
            }
            
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);
            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = NewsListModel::select('*')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    /* LOG */
                    $this->log('Delete News',$row,NewsListModel::class); 
                    NewsListModel::where('id', $id)->delete();
                }
            }
        }
        response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
    }

    /* Cat */

    public function manCat($com, $act, $type, Request $request)
    {
        if ($request->isMethod('get') && !empty($request->keyword)) {
            $keyword = $request->keyword;
        }
        if ($request->isMethod('get') && !empty($request->id_list)) {
            $id_list = $request->id_list;
        }
        $query = NewsCatModel::select('id', 'id_list', 'name'.$this->locale, 'photo', 'desc'.$this->locale, 'slug'.$this->locale, 'status', 'numb')
            ->where('type', $type);
        if (!empty($keyword)) $query->where('name'.$this->locale, 'like', '%' . $keyword . '%');
        if (!empty($id_list)) $query->where('id_list', '=', $id_list);
        $items = $query
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10);
        return view('news.cat.man', ['items' => $items]);
    }

    public function editCat($com, $act, $type, Request $request)
    {
        $id = $request->id;
        $item = [];
        $gallery = [];
        if (!empty($id)) {
            $item = NewsCatModel::select('*')
                ->where('type', $type)
                ->where('id', $id)
                ->orderBy('numb', 'asc')
                ->first();
        }
        if (!empty($this->configType->$type->categories->cat->gallery_categories)) {
            $gallery = GalleryModel::select('*')
                ->where('com', $com)
                ->where('type', $type)
                ->where('type_parent', $type)
                ->where('id_parent', $id)
                ->orderBy('numb', 'asc')
                ->get();
        }
        return view('news.cat.add', ['item' => $item, 'gallery' => $gallery]);
    }

    public function saveCat($com, $act, $type, Request $request)
    {
        if (!empty($request->csrf_token)) {
            /* Post dữ liệu */
            $message = '';
            $response = array();
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $data = (!empty($request->data)) ? $request->data : null;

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

                if (!empty($this->configType->$type->categories->cat->slug_categories)) {
                    foreach (config('app.slugs') as $k => $v) {
                        if (!empty($request->{'slug' . $k})) $data['slug' . $k] = Func::changeTitle(htmlspecialchars($request->{'slug' . $k}));
                        else $data['slug' . $k] = (!empty($data['name' . $k])) ? Func::changeTitle($data['name' . $k]) : '';
                    }
                }
                $data['type'] = $type;
            }

            /* Post seo */
            if (!empty($this->configType->$type->categories->cat->seo_categories)) {
                $dataSeo = $this->getSeo($request);
            }

            if (!empty($this->configType->$type->categories->cat->slug_categories)) {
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
                if (NewsCatModel::where('id', $id)->where('type', $type)->update($data)) {
                    /* LOG */
                    $this->log('Update News',$data,NewsCatModel::class); 
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->cat->images)) {
                        foreach ($this->configType->$type->categories->cat->images as $key => $photo) {

                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(NewsCatModel::class, $request, $file, $cropFile, $id, 'news', $key);
                            } else {
                                $this->insertImge(NewsCatModel::class, $request, $file, $id, 'news', $key);
                            }
                        }
                    }

                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->cat->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id, $com, $type, $type);
                    }
                    /* SEO */
                    if (!empty($this->configType->$type->categories->cat->seo_categories)) {
                        $this->insertSeo($com, $act, $type, $id, $dataSeo);
                    }
                    /* SLUG */
                    if (!empty($this->configType->$type->categories->cat->slug_categories)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id, $dataSlug);
                    }
                    return $this->linkRequest($com, $act, $type, $id, $request);
                } else {
                    return transfer(__('admin.capnhatdulieuthatbai'), true, linkReferer());
                }
            } else {
                $data['date_created'] = time();
                $itemSave = NewsCatModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* LOG */
                    $this->log('Update News',$data,NewsCatModel::class); 
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->cat->images)) {
                        foreach ($this->configType->$type->categories->cat->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(NewsCatModel::class, $request, $file, $cropFile, $id_insert, 'news', $key);
                            } else {
                                $this->insertImge(NewsCatModel::class, $request, $file, $id_insert, 'news', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->cat->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id_insert, $com, $type, $type);
                    }
                    /* SEO */
                    if (!empty($this->configType->$type->categories->cat->seo_categories)) {
                        $this->insertSeo($com, $act, $type, $id_insert, $dataSeo);
                    }

                    /* SLUG */
                    if (!empty($this->configType->$type->categories->cat->slug_categories)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id_insert, $dataSlug);
                    }
                    return $this->linkRequest($com, $act, $type, $id_insert, $request);
                } else {
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
                }
            }
        }
    }

    public function deleteCat($com, $act, $type, Request $request)
    {
        if (!empty($request->id)) {
            $id = $request->id;
            $row = NewsCatModel::select('*')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                /* LOG */
                $this->log('Delete News',$row,NewsCatModel::class); 
                NewsCatModel::where('id', $id)->delete();
            }
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);

            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = NewsCatModel::select('*')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    /* LOG */
                    $this->log('Delete News',$row,NewsCatModel::class); 
                    NewsCatModel::where('id', $id)->delete();
                }
            }
        }
        response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
    }

    /* Item */

    public function manItem($com, $act, $type, Request $request)
    {

        if ($request->isMethod('get') && !empty($request->keyword)) {
            $keyword = $request->keyword;
        }

        if ($request->isMethod('get') && !empty($request->id_list)) {
            $id_list = $request->id_list;
        }

        if ($request->isMethod('get') && !empty($request->id_cat)) {
            $id_cat = $request->id_cat;
        }

        $query = NewsItemModel::select('id', 'id_list', 'id_cat', 'name'.$this->locale, 'photo', 'desc'.$this->locale, 'slug'.$this->locale, 'status', 'numb')
            ->where('type', $type);
        if (!empty($keyword)) $query->where('name'.$this->locale, 'like', '%' . $keyword . '%');
        if (!empty($id_list)) $query->where('id_list', '=', $id_list);
        if (!empty($id_cat)) $query->where('id_cat', '=', $id_cat);
        $items = $query
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10);
        return view('news.item.man', ['items' => $items]);
    }

    public function editItem($com, $act, $type, Request $request)
    {
        $id = $request->id;
        $item = [];
        $gallery = [];
        if (!empty($id)) {
            $item = NewsItemModel::select('*')
                ->where('type', $type)
                ->where('id', $id)
                ->orderBy('numb', 'asc')
                ->first();
        }
        if (!empty($this->configType->$type->categories->cat->gallery_categories)) {
            $gallery = GalleryModel::select('*')
                ->where('com', $com)
                ->where('type', $type)
                ->where('type_parent', $type)
                ->where('id_parent', $id)
                ->orderBy('numb', 'asc')
                ->get();
        }
        return view('news.item.add', ['item' => $item, 'gallery' => $gallery]);
    }

    public function saveItem($com, $act, $type, Request $request)
    {
        if (!empty($request->csrf_token)) {
            /* Post dữ liệu */
            $message = '';
            $response = array();
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $data = (!empty($request->data)) ? $request->data : null;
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

                if (!empty($this->configType->$type->categories->item->slug_categories)) {
                    foreach (config('app.slugs') as $k => $v) {
                        if (!empty($request->{'slug' . $k})) $data['slug' . $k] = Func::changeTitle(htmlspecialchars($request->{'slug' . $k}));
                        else $data['slug' . $k] = (!empty($data['name' . $k])) ? Func::changeTitle($data['name' . $k]) : '';
                    }
                }

                $data['type'] = $type;
            }

            /* Post seo */
            if (!empty($this->configType->$type->categories->item->seo_categories)) {
                $dataSeo = $this->getSeo($request);
            }

            if (!empty($this->configType->$type->categories->item->slug_categories)) {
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
                if (NewsItemModel::where('id', $id)->where('type', $type)->update($data)) {
                    /* LOG */
                    $this->log('Update News',$data,NewsItemModel::class); 
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->item->images)) {
                        foreach ($this->configType->$type->categories->item->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(NewsItemModel::class, $request, $file, $cropFile, $id, 'news', $key);
                            } else {
                                $this->insertImge(NewsItemModel::class, $request, $file, $id, 'news', $key);
                            }
                        }
                    }

                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->item->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id, $com, $type, $type);
                    }

                    /* SEO */
                    if (!empty($this->configType->$type->categories->item->seo_categories)) {
                        $this->insertSeo($com, $act, $type, $id, $dataSeo);
                    }

                    /* SLUG */
                    if (!empty($this->configType->$type->categories->item->slug_categories)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id, $dataSlug);
                    }
                    return $this->linkRequest($com, $act, $type, $id, $request);
                } else {
                    return transfer(__('admin.capnhatdulieuthatbai'), true, linkReferer());
                }
            } else {
                $data['date_created'] = time();
                $itemSave = NewsItemModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* LOG */
                    $this->log('Create News',$data,NewsItemModel::class); 
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->item->images)) {
                        foreach ($this->configType->$type->categories->item->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(NewsItemModel::class, $request, $file, $cropFile, $id_insert, 'news', $key);
                            } else {
                                $this->insertImge(NewsItemModel::class, $request, $file, $id_insert, 'news', $key);
                            }
                        }
                    }

                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->item->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id_insert, $com, $type, $type);
                    }

                    /* SEO */
                    if (!empty($this->configType->$type->categories->item->seo_categories)) {
                        $this->insertSeo($com, $act, $type, $id_insert, $dataSeo);
                    }

                    /* SLUG */
                    if (!empty($this->configType->$type->categories->item->slug_categories)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id_insert, $dataSlug);
                    }
                    return $this->linkRequest($com, $act, $type, $id_insert, $request);
                } else {
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
                }
            }
        }
    }

    public function deleteItem($com, $act, $type, Request $request)
    {
        if (!empty($request->id)) {
            $id = $request->id;
            $row = NewsItemModel::select('*')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                /* LOG */
                $this->log('Delete News',$row,NewsItemModel::class); 
                NewsItemModel::where('id', $id)->delete();
            }
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);

            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = NewsItemModel::select('*')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    /* LOG */
                    $this->log('Delete News',$row,NewsItemModel::class); 
                    NewsItemModel::where('id', $id)->delete();
                }
            }
        }
        response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
    }

    /* Sub */

    public function manSub($com, $act, $type, Request $request)
    {
        if ($request->isMethod('get') && !empty($request->keyword)) {
            $keyword = $request->keyword;
        }

        if ($request->isMethod('get') && !empty($request->id_list)) {
            $id_list = $request->id_list;
        }

        if ($request->isMethod('get') && !empty($request->id_cat)) {
            $id_cat = $request->id_cat;
        }

        if ($request->isMethod('get') && !empty($request->id_item)) {
            $id_item = $request->id_item;
        }

        $query = NewsSubModel::select('id', 'id_list', 'id_cat', 'id_item', 'name'.$this->locale, 'photo', 'desc'.$this->locale, 'slug'.$this->locale, 'status', 'numb')
            ->where('type', $type);
        if (!empty($keyword)) $query->where('name'.$this->locale, 'like', '%' . $keyword . '%');
        if (!empty($id_list)) $query->where('id_list', '=', $id_list);
        if (!empty($id_cat)) $query->where('id_cat', '=', $id_cat);
        if (!empty($id_item)) $query->where('id_item', '=', $id_item);
        $items = $query
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10);
        return view('news.sub.man', ['items' => $items]);
    }

    public function editSub($com, $act, $type, Request $request)
    {
        $id = $request->id;
        $item = [];
        $gallery = [];
        if (!empty($id)) {
            $item = NewsSubModel::select('*')
                ->where('type', $type)
                ->where('id', $id)
                ->orderBy('numb', 'asc')
                ->first();
        }

        if (!empty($this->configType->$type->categories->sub->gallery_categories)) {
            $gallery = GalleryModel::select('*')
                ->where('com', $com)
                ->where('type', $type)
                ->where('type_parent', $type)
                ->where('id_parent', $id)
                ->orderBy('numb', 'asc')
                ->get();
        }
        return view('news.sub.add', ['item' => $item, 'gallery' => $gallery]);
    }

    public function saveSub($com, $act, $type, Request $request)
    {
        if (!empty($request->csrf_token)) {
            /* Post dữ liệu */
            $message = '';
            $response = array();
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $data = (!empty($request->data)) ? $request->data : null;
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

                if (!empty($this->configType->$type->categories->sub->slug_categories)) {
                    foreach (config('app.slugs') as $k => $v) {
                        if (!empty($request->{'slug' . $k})) $data['slug' . $k] = Func::changeTitle(htmlspecialchars($request->{'slug' . $k}));
                        else $data['slug' . $k] = (!empty($data['name' . $k])) ? Func::changeTitle($data['name' . $k]) : '';
                    }
                }
                $data['type'] = $type;
            }

            /* Post seo */
            if (!empty($this->configType->$type->categories->sub->seo_categories)) {
                $dataSeo = $this->getSeo($request);
            }

            if (!empty($this->configType->$type->categories->sub->slug_categories)) {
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
                if (NewsSubModel::where('id', $id)->where('type', $type)->update($data)) {
                    /* LOG */
                    $this->log('Update News',$data,NewsSubModel::class); 
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->sub->images)) {
                        foreach ($this->configType->$type->categories->sub->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(NewsSubModel::class, $request, $file, $cropFile, $id, 'news', $key);
                            } else {
                                $this->insertImge(NewsSubModel::class, $request, $file, $id, 'news', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->sub->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id, $com, $type, $type);
                    }
                    /* SEO */
                    if (!empty($this->configType->$type->categories->sub->seo_categories)) {
                        $this->insertSeo($com, $act, $type, $id, $dataSeo);
                    }
                    /* SLUG */
                    if (!empty($this->configType->$type->categories->sub->slug_categories)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id, $dataSlug);
                    }
                    return $this->linkRequest($com, $act, $type, $id, $request);
                } else {
                    return transfer(__('admin.capnhatdulieuthatbai'), true, linkReferer());
                }
            } else {
                $data['date_created'] = time();
                $itemSave = NewsSubModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* LOG */
                    $this->log('Create News',$data,NewsSubModel::class); 
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->sub->images)) {
                        foreach ($this->configType->$type->categories->sub->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(NewsSubModel::class, $request, $file, $cropFile, $id_insert, 'news', $key);
                            } else {
                                $this->insertImge(NewsSubModel::class, $request, $file, $id_insert, 'news', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->sub->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id_insert, $com, $type, $type);
                    }
                    /* SEO */
                    if (!empty($this->configType->$type->categories->sub->seo_categories)) {
                        $this->insertSeo($com, $act, $type, $id_insert, $dataSeo);
                    }
                    /* SLUG */
                    if (!empty($this->configType->$type->categories->sub->slug_categories)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id_insert, $dataSlug);
                    }
                    return $this->linkRequest($com, $act, $type, $id_insert, $request);
                } else {
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
                }
            }
        }
    }

    public function deleteSub($com, $act, $type, Request $request)
    {
        if (!empty($request->id)) {
            $id = $request->id;
            $row = NewsSubModel::select('*')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                /* LOG */
                $this->log('Delete News',$row,NewsSubModel::class); 
                NewsSubModel::where('id', $id)->delete();
            }
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);
            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = NewsSubModel::select('*')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    /* LOG */
                    $this->log('Delete News',$row,NewsSubModel::class); 
                    NewsSubModel::where('id', $id)->delete();
                }
            }
        }
        response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
    }

    /* Sub */

    public function man($com, $act, $type, Request $request)
    {
        $time = (isset($request->time)) ? htmlspecialchars($request->time) : '';
        $keyword = (!empty($request->keyword)) ? htmlspecialchars($request->keyword) : '';
        $id_list = (!empty($request->id_list)) ? htmlspecialchars($request->id_list) : 0;
        $id_cat = (!empty($request->id_cat)) ? htmlspecialchars($request->id_cat) : 0;
        $id_item = (!empty($request->id_item)) ? htmlspecialchars($request->id_item) : 0;
        $id_sub = (!empty($request->id_sub)) ? htmlspecialchars($request->id_sub) : 0;
        $id_parent = (!empty($request->id_parent)) ? htmlspecialchars($request->id_parent) : 0;
        $query = NewsModel::select('id', 'id_list', 'id_cat', 'id_item', 'id_sub', 'name'.$this->locale, 'photo', 'desc'.$this->locale, 'slug'.$this->locale, 'status', 'numb', 'numb')
            ->where('type', $type);
        if (!empty($time)) {
            $time = explode(" to ", $time);
            $date_from = Carbon::createFromFormat('d/m/Y', $time[0])->startOfDay()->toDateTimeString();
             if(!empty($time[1])){
                $date_to = Carbon::createFromFormat('d/m/Y', $time[1])->endOfDay()->toDateTimeString();
                $query->where('created_at', '<=', $date_to);
            }
            $query->where('created_at', '>=', $date_from);
        }
        if (!empty($keyword)) $query->where('name'.$this->locale, 'like', '%' . $keyword . '%');
        if (!empty($id_list)) $query->where('id_list', '=', $id_list);
        if (!empty($id_cat)) $query->where('id_cat', '=', $id_cat);
        if (!empty($id_item)) $query->where('id_item', '=', $id_item);
        if (!empty($id_sub)) $query->where('id_sub', '=', $id_sub);
        if (!empty($id_parent)) $query->where('id_parent', '=', $id_parent);
        $items = $query->orderBy('numb', 'asc')->orderBy('id', 'desc')->paginate(10);
        if ($items->currentPage() > $items->lastPage()) {
            return redirect($request->fullUrlWithQuery(['page' => $items->lastPage()]));
        }
        return view('news.man.man', ['items' => $items, 'id_parent' => $id_parent]);
    }

    public function edit($com, $act, $type, Request $request)
    {
        $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
        $id_parent = (!empty($request->id_parent)) ? htmlspecialchars($request->id_parent) : 0;

        $item = [];
        $gallery = [];
        $options2 = [];

        if (!empty($id)) {
            $item = NewsModel::select('*')
                ->where('type', $type)
                ->where('id', $id)
                ->orderBy('numb', 'asc')
                ->first();
            $options2 = $item['options2'];
        }

        if (!empty($this->configType->$type->gallery)) {
            $gallery = GalleryModel::select('*')
                ->where('com', $com)
                ->where('type', $type)
                ->where('type_parent', $type)
                ->where('id_parent', $id)
                ->orderBy('numb', 'asc')
                ->get();
        }

        return view('news.man.add', ['item' => $item, 'gallery' => $gallery, 'id_parent' => $id_parent, 'options2' => $options2]);
    }

    public function save($com, $act, $type, Request $request)
    {
        if (!empty($request->csrf_token)) {
            /* Post dữ liệu */
            $message = '';
            $response = array();
            $params = array();
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $options2 = NewsModel::find($id)?->options2 ?? [];
            $id_parent = (!empty($request->id_parent)) ? htmlspecialchars($request->id_parent) : 0;
            $data = (!empty($request->data)) ? $request->data : null;
            $dataTags = (!empty($request->input('dataTags'))) ? $request->input('dataTags') : null;
            $buildSchema = !empty($request->has('build-schema'));
            $dataSchema = (!empty($request->input('dataSchema'))) ? $request->input('dataSchema') : null;
            if (!empty($id_parent)) {
                $params['id_parent'] = $id_parent;
                $data['id_parent'] = $id_parent;
            }
            $params['page'] = $request->page;
            if ($data) {
                foreach ($data as $column => $value) {
                    if (is_array($value)) {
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
                $data['date_publish'] = (!empty($data['date_publish'])) ? Carbon::createFromFormat('d/m/Y H:i', $data['date_publish'])->toDateTimeString() : Carbon::now()->toDateTimeString();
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
                if (NewsModel::where('id', $id)->where('type', $type)->update($data)) {
                    /* LOG */
                    $this->log('Update News',$data,NewsModel::class); 
                    if (!empty($this->configType->$type->tags)) {
                        $this->insertTags(NewsTagsModel::class, $request, $dataTags, $id, 'news');
                    }
                    /* Options2 */
                    if (!empty($this->configType->$type->options2)) {
                        foreach ($this->configType->$type->options2 as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            if (!empty($file) && class_exists(NewsModel::class)) {
                                $photoUpdate = array();
                                $filename =  Func::nameImg($file->getClientOriginalName());
                                if ($file->storeAs('file', $filename)) {
                                    $row = NewsModel::select('options2')->where('id', $id)->first();
                                    $row_options2 = $row['options2'] ?? [];
                                    $row_options2[$key] = $filename;
                                    $photoUpdate['options2'] = $row_options2;
                                    NewsModel::where('id', $id)->update($photoUpdate);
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
                                $this->insertImgeCrop(NewsModel::class, $request, $file, $cropFile, $id, 'news', $key);
                            } else {
                                $this->insertImge(NewsModel::class, $request, $file, $id, 'news', $key);
                            }
                        }
                    }

                    /* ALBUM */
                    if (!empty($this->configType->$type->gallery)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id, $com, $type, $type, 'news');
                    }

                    /* FILE */
                    if (!empty($this->configType->$type->file)) {
                        $file = $request->file('file-taptin');
                        $this->insertImge(NewsModel::class, $request, $file, $id, 'file', 'file');
                    }

                    /* SEO */
                    if (!empty($this->configType->$type->seo)) {
                        $this->insertSeo($com, $act, $type, $id, $dataSeo);
                    }

                    /* Schema */
                    if (!empty($this->configType->$type->schema)) {
                        $this->insertSchemaNews(NewsModel::class, $com, $act, $type, $id, NewsModel::find($id), $dataSeo, $buildSchema, $dataSchema);
                    }

                    /* SLUG */
                    if (!empty($this->configType->$type->slug)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id, $dataSlug);
                    }
                    return $this->linkRequest($com, $act, $type, $id, $request);
                } else {
                    return transfer(__('admin.capnhatdulieuthatbai'), true, linkReferer());
                }
            } else {
                $data['date_created'] = time();
                $itemSave = NewsModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* LOG */
                    $this->log('Create News',$data,NewsModel::class); 
                    if (!empty($this->configType->$type->tags)) {
                        $this->insertTags(NewsTagsModel::class, $request, $dataTags, $id);
                    }
                    /* Options2 */
                    if (!empty($this->configType->$type->options2)) {
                        foreach ($this->configType->$type->options2 as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            if (!empty($file) && class_exists(NewsModel::class)) {
                                $photoUpdate = array();
                                $filename =  Func::nameImg($file->getClientOriginalName());
                                if ($file->storeAs('file', $filename)) {
                                    $row = NewsModel::select('options2')->where('id', $id_insert)->first();
                                    $row_options2 = $row['options2'] ?? [];
                                    $row_options2[$key] = $filename;
                                    $photoUpdate['options2'] = $row_options2;
                                    NewsModel::where('id', $id_insert)->update($photoUpdate);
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
                                $this->insertImgeCrop(NewsModel::class, $request, $file, $cropFile, $id_insert, 'news', $key);
                            } else {
                                $this->insertImge(NewsModel::class, $request, $file, $id_insert, 'news', $key);
                            }
                        }
                    }

                    /* FILE DOWNLOAD */
                    if (!empty($this->configType->$type->file)) {
                        $file = $request->file('file-taptin');
                        $this->insertImge(NewsModel::class, $request, $file, $id_insert, 'file', 'file');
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

                    /* Schema */
                    if (!empty($this->configType->$type->schema)) {
                        $this->insertSchemaNews(NewsModel::class, $com, $act, $type, $id_insert, $itemSave, $dataSeo, $buildSchema, $dataSchema);
                    }

                    /* SLUG */
                    if (!empty($this->configType->$type->slug)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id_insert, $dataSlug);
                    }
                    return $this->linkRequest($com, $act, $type, $id_insert, $request);
                } else {
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], $params ?? []));
                }
            }
        }
    }

    public function delete($com, $act, $type, Request $request)
    {
        $id_parent = (!empty($request->id_parent)) ? htmlspecialchars($request->id_parent) : 0;
        if (!empty($id_parent)) {
            $params['id_parent'] = $id_parent;
        }
        if (!empty($request->id)) {
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $row = NewsModel::select('*')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                /* LOG */
                $this->log('Delete photo',$row,NewsModel::class); 
                NewsModel::where('id', $id)->delete();
            }
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);
            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = NewsModel::select('id', 'photo', 'icon')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    /* LOG */
                    $this->log('Delete photo',$row,NewsModel::class); 
                    NewsModel::where('id', $id)->delete();
                }
            }
        }
        response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], $params ?? []));
    }

    public function sendMessageOnesignal($heading = '', $content = '', $url = 'https://www.google.com/', $photo = '')
    {
        $contents = array(
            "en" => $content
        );
        $headings = array(
            "en" => $heading
        );
        $uphoto =  assets_photo('', $photo);
        $fields = array(
            'app_id' => config('app.oneSignal.id'),
            'included_segments' => array('All'),
            'contents' => $contents,
            'headings' => $headings,
            'url' => $url,
            'chrome_web_image' => $uphoto
        );
        $fields = json_encode($fields);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json; charset=utf-8',
            'Authorization: Basic ' . config('app.oneSignal.restId')
        ));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        $response = curl_exec($ch);
        curl_close($ch);
        return $response;
    }

    /* Sync onesignal */
    public function send($com, $act, $type, Request $request)
    {
        $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
        if ($id) {
            $row = NewsModel::select('*')
                ->where('type', 'thong-bao-day')
                ->where('id', $id)
                ->orderBy('numb', 'asc')
                ->first();
            $this->sendMessageOnesignal($row['name'.$this->locale], $row['desc'.$this->locale], $row['link'], $row['photo']);
            return transfer(__('admin.guithongbaothanhcong'), true, linkReferer());
        } else {
            return transfer(__('admin.guithongbaothatbai'), false, linkReferer());
        }
    }
}
