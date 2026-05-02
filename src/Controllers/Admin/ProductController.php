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
use NASANICORE\Models\ProductCatModel;
use NASANICORE\Models\ProductItemModel;
use NASANICORE\Models\ProductListModel;
use NASANICORE\Models\ProductBrandModel;
use NASANICORE\Models\ProductModel;
use NASANICORE\Models\ProductPropertiesModel;
use NASANICORE\Models\ProductSubModel;
use NASANICORE\Models\ProductTagsModel;
use NASANICORE\Models\PropertiesListModel;
use NASANICORE\Models\SeoModel;
use NASANICORE\Models\SlugModel;
use NASANICORE\Traits\TraitSave;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Helper\Sample;

class ProductController
{
    private $configType;
    private $upload;
    private $locale;
    use TraitSave;
    public function __construct()
    {
        $this->configType = json_decode(json_encode(config('type')))->product;
        $this->locale = (count(config('app.slugs'))>1)? session()->get('locale-admin')??'vi':'vi';
    }
    /* Brand */
    public function manBrand($com, $act, $type, Request $request)
    {
        if ($request->isMethod('get') && !empty($request->keyword)) {
            $keyword = $request->keyword;
        }
        $query = ProductBrandModel::select('id', 'name'.$this->locale, 'photo', 'desc'.$this->locale, 'slug'.$this->locale, 'status', 'numb')
            ->where('type', $type);
        if (!empty($keyword)) $query->where('name'.$this->locale, 'like', '%' . $keyword . '%');
        $items = $query
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10);
        return view('product.brand.man', ['items' => $items]);
    }
    public function editBrand($com, $act, $type, Request $request)
    {
        $id = $request->id;
        $item = [];
        if (!empty($id)) {
            $item = ProductBrandModel::select('*')
                ->where('type', $type)
                ->where('id', $id)
                ->orderBy('numb', 'asc')
                ->first();
        }
        return view('product.brand.add', ['item' => $item]);
    }
    public function saveBrand($com, $act, $type, Request $request)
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

                if (!empty($this->configType->$type->brand->slug_brand)) {
                    foreach (config('app.slugs') as $k => $v) {
                        if (!empty($request->{'slug' . $k})) $data['slug' . $k] = Func::changeTitle(htmlspecialchars($request->{'slug' . $k}));
                        else $data['slug' . $k] = (!empty($data['name' . $k])) ? Func::changeTitle($data['name' . $k]) : '';
                    }
                }
                
                $data['type'] = $type;
            }
            if (!empty($this->configType->$type->brand->seo_brand)) {
                $dataSeo = $this->getSeo($request);
            }
            if (!empty($this->configType->$type->brand->slug_brand)) {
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
                $response['status'] = 'danger';
                $message = base64_encode(json_encode($response));
                Flash::set('message', $message);
                response()->redirect(linkReferer());
            }
            if ($id) {
                $data['date_updated'] = time();
                if (ProductBrandModel::where('id', $id)->where('type', $type)->update($data)) {
                    /* IMAGE */
                    if (!empty($this->configType->$type->brand->images)) {
                        foreach ($this->configType->$type->categories->list->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(ProductBrandModel::class, $request, $file, $cropFile, $id, 'product', $key);
                            } else {
                                $this->insertImge(ProductBrandModel::class, $request, $file, $id, 'product', $key);
                            }
                        }
                    }
                    if (!empty($this->configType->$type->brand->seo_brand)) {
                        $this->insertSeo($com, $act, $type, $id, $dataSeo);
                    }
                    if (!empty($this->configType->$type->brand->slug_brand)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id, $dataSlug);
                    }
                    return $this->linkRequest($com, 'man', $type, $id, $request);
                } else {
                    return transfer(__('admin.capnhatdulieuthatbai'), false, linkReferer());
                }
            } else {
                $data['date_created'] = time();
                $itemSave = ProductBrandModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* IMAGE */
                    if (!empty($this->configType->$type->brand->images)) {
                        foreach ($this->configType->$type->brand->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(ProductBrandModel::class, $request, $file, $cropFile, $id_insert, 'product', $key);
                            } else {
                                $this->insertImge(ProductBrandModel::class, $request, $file, $id_insert, 'product', $key);
                            }
                        }
                    }
                    if (!empty($this->configType->$type->brand->seo_brand)) {
                        $this->insertSeo($com, $act, $type, $id_insert, $dataSeo);
                    }
                    if (!empty($this->configType->$type->brand->slug_brand)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id_insert, $dataSlug);
                    }
                    return $this->linkRequest($com, 'man', $type, $id_insert, $request);
                } else {
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
                }
            }
        }
    }

    public function deleteBrand($com, $act, $type, Request $request)
    {
        if (!empty($request->id)) {
            $id = $request->id;
            $row = ProductBrandModel::select('id', 'photo')->where('id', $id)->first();
            if (!empty($row)) {
                ProductBrandModel::where('id', $id)->delete();
            }
            // SlugModel::where('id_parent', $id)->where('com', $com)->where('type', $type)->delete();
            // SeoModel::where('id_parent', $id)->where('com', $com)->where('type', $type)->delete();
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);
            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = ProductBrandModel::select('id', 'photo')->where('id', $id)->first();
                if (!empty($row)) {
                    ProductBrandModel::where('id', $id)->delete();
                }
                // SlugModel::where('id_parent', $id)->where('com', $com)->where('type', $type)->delete();
                // SeoModel::where('id_parent', $id)->where('com', $com)->where('type', $type)->delete();
            }
        }
        response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
    }
    /* List */
    public function manList($com, $act, $type, Request $request)
    {
        if ($request->isMethod('get') && !empty($request->keyword)) {
            $keyword = $request->keyword;
        }
        $query = ProductListModel::select('id', 'name'.$this->locale, 'desc'.$this->locale, 'slug'.$this->locale, 'photo', 'status', 'numb')
            ->where('type', $type);
        if (!empty($keyword)) $query->where('name'.$this->locale, 'like', '%' . $keyword . '%');
        $items = $query
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10);
 
        return view('product.list.man', ['items' => $items]);
    }

    // public function manList($com, $act, $type, Request $request)
    // {
    //     $keyword = $request->query('keyword'); 
    //     $items = ProductListModel::query()
    //         ->selectLang(
    //             fields: ['name','slug',''],
    //             locale: $this->locale,
    //             baseSelect: ['id','photo','status','numb'],
    //             fallbackLocale: config('app.fallback_locale', ''.$this->locale) 
    //         )
    //         ->where('type', $type)
    //         ->whereLangLike('name', $keyword, $this->locale)
    //         ->orderBy('numb', 'asc')
    //         ->orderBy('id', 'desc')
    //         ->paginate(10)
    //         ->appends($request->query());
           
    //     return view('product.list.man', compact('items'));
    // }

    public function editList($com, $act, $type, Request $request)
    {
        $id = $request->id;
        $item = [];
        $gallery = [];
        if (!empty($id)) {
            $item = ProductListModel::select('*')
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
        return view('product.list.add', ['item' => $item, 'gallery' => $gallery]);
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
                if (ProductListModel::where('id', $id)->where('type', $type)->update($data)) {
                    /* LOG */
                    $this->log('Update Product',$data,ProductListModel::class);
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->list->images)) {
                        foreach ($this->configType->$type->categories->list->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(ProductListModel::class, $request, $file, $cropFile, $id, 'product', $key);
                            } else {
                                $this->insertImge(ProductListModel::class, $request, $file, $id, 'product', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->list->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id, $com, $type, $type, 'product');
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
                    return transfer(__('admin.capnhatdulieuthatbai'), false, linkReferer());
                }
            } else {
                $data['date_created'] = time();
                $itemSave = ProductListModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* LOG */
                    $this->log('Create Product',$data,ProductListModel::class);
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->list->images)) {
                        foreach ($this->configType->$type->categories->list->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(ProductListModel::class, $request, $file, $cropFile, $id_insert, 'product', $key);
                            } else {
                                $this->insertImge(ProductListModel::class, $request, $file, $id_insert, 'product', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->list->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id_insert, $com, $type, $type, 'product');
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
            $row = ProductListModel::select('*')
                ->where('id', $id)
                ->first();
            
            // $rowGallery = GalleryModel::select('id', 'photo')->where('id_parent', $id)->where('com', $com)->where('type', $type)->get();
            if (!empty($row)) {
                /* LOG */
                $this->log('Delete Product',$row,ProductListModel::class);
                ProductListModel::where('id', $id)->delete();
            }
            // if (!empty($rowGallery)) {
            //     GalleryModel::where('id_parent', $id)->where('com', $com)->where('type', $type)->delete();
            // }
            // SlugModel::where('id_parent', $id)->where('com', $com)->where('type', $type)->delete();
            // SeoModel::where('id_parent', $id)->where('com', $com)->where('type', $type)->delete();
            
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);
            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = ProductListModel::select('*')
                    ->where('id', $id)
                    ->first();
                
                // $rowGallery = GalleryModel::select('id', 'photo')->where('id_parent', $id)->where('com', $com)->where('type', $type)->get();
                if (!empty($row)) {
                    /* LOG */
                    $this->log('Delete Product',$row,ProductListModel::class);
                    ProductListModel::where('id', $id)->delete();
                }
                // if (!empty($rowGallery)) {
                //     GalleryModel::where('id_parent', $id)->where('com', $com)->where('type', $type)->delete();
                // }
                // SlugModel::where('id_parent', $id)->where('com', $com)->where('type', $type)->delete();
                // SeoModel::where('id_parent', $id)->where('com', $com)->where('type', $type)->delete();
                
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
        $query = ProductCatModel::select('id', 'id_list', 'name'.$this->locale, 'photo', 'desc'.$this->locale, 'slug'.$this->locale, 'status', 'numb')
            ->where('type', $type);
        if (!empty($keyword)) $query->where('name'.$this->locale, 'like', '%' . $keyword . '%');
        if (!empty($id_list)) $query->where('id_list', '=', $id_list);
        $items = $query
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10);
        return view('product.cat.man', ['items' => $items]);
    }

    public function editCat($com, $act, $type, Request $request)
    {
        $id = $request->id;
        $item = [];
        $gallery = [];
        if (!empty($id)) {
            $item = ProductCatModel::select('*')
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
        return view('product.cat.add', ['item' => $item, 'gallery' => $gallery]);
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
                if (ProductCatModel::where('id', $id)->where('type', $type)->update($data)) {
                    /* LOG */
                    $this->log('Update Product',$data,ProductCatModel::class);
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->cat->images)) {
                        foreach ($this->configType->$type->categories->cat->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(ProductCatModel::class, $request, $file, $cropFile, $id, 'product', $key);
                            } else {
                                $this->insertImge(ProductCatModel::class, $request, $file, $id, 'product', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->cat->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id, $com, $type, $type, 'product');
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
                $itemSave = ProductCatModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* LOG */
                    $this->log('Create Product',$data,ProductCatModel::class);
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->cat->images)) {
                        foreach ($this->configType->$type->categories->cat->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(ProductCatModel::class, $request, $file, $cropFile, $id_insert, 'product', $key);
                            } else {
                                $this->insertImge(ProductCatModel::class, $request, $file, $id_insert, 'product', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->cat->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id_insert, $com, $type, $type, 'product');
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
        $listid = $request->listid ? explode(",", $request->listid) : [$request->id];
        if (!empty($request->id)) {
            $id = $request->id;
            $row = ProductCatModel::select('*')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                /* LOG */
                $this->log('Delete Product',$row,ProductCatModel::class);
                ProductCatModel::where('id', $id)->delete();
            }
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);
            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = ProductCatModel::select('*')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    /* LOG */
                    $this->log('Delete Product',$row,ProductCatModel::class);
                    ProductCatModel::where('id', $id)->delete();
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
        $query = ProductItemModel::select('id', 'id_list', 'id_cat', 'name'.$this->locale, 'photo', 'desc'.$this->locale, 'slug'.$this->locale, 'status', 'numb')
            ->where('type', $type);
        if (!empty($keyword)) $query->where('name'.$this->locale, 'like', '%' . $keyword . '%');
        if (!empty($id_list)) $query->where('id_list', '=', $id_list);
        if (!empty($id_cat)) $query->where('id_cat', '=', $id_cat);
        $items = $query
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10);
        return view('product.item.man', ['items' => $items]);
    }

    public function editItem($com, $act, $type, Request $request)
    {
        $id = $request->id;
        $item = [];
        $gallery = [];
        if (!empty($id)) {
            $item = ProductItemModel::select('*')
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
        return view('product.item.add', ['item' => $item, 'gallery' => $gallery]);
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
                if (ProductItemModel::where('id', $id)->where('type', $type)->update($data)) {
                    /* LOG */
                    $this->log('Update Product',$data,ProductItemModel::class);
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->item->images)) {
                        foreach ($this->configType->$type->categories->item->images as $key => $photo) {

                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(ProductItemModel::class, $request, $file, $cropFile, $id, 'product', $key);
                            } else {
                                $this->insertImge(ProductItemModel::class, $request, $file, $id, 'product', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->item->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id, $com, $type, $type, 'product');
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
                    return transfer(__('admin.capnhatdulieuthatbai'), false, linkReferer());
                }
            } else {
                $data['date_created'] = time();
                $itemSave = ProductItemModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* LOG */
                    $this->log('Create Product',$data,ProductItemModel::class);
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->item->images)) {
                        foreach ($this->configType->$type->categories->item->images as $key => $photo) {

                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(ProductItemModel::class, $request, $file, $cropFile, $id_insert, 'product', $key);
                            } else {
                                $this->insertImge(ProductItemModel::class, $request, $file, $id_insert, 'product', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->item->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id_insert, $com, $type, $type, 'product');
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
            $row = ProductItemModel::select('id', 'photo')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                ProductItemModel::where('id', $id)->delete();
            }
            /* LOG */
            $this->log('Delete Product',$id,ProductItemModel::class);
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);
            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = ProductItemModel::select('*')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    /* LOG */
                    $this->log('Delete Product',$row,ProductItemModel::class);
                    ProductItemModel::where('id', $id)->delete();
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
        $query = ProductSubModel::select('id', 'id_list', 'id_cat', 'id_item', 'name'.$this->locale, 'photo', 'desc'.$this->locale, 'slug'.$this->locale, 'status', 'numb')
            ->where('type', $type);
        if (!empty($keyword)) $query->where('name'.$this->locale, 'like', '%' . $keyword . '%');
        if (!empty($id_list)) $query->where('id_list', '=', $id_list);
        if (!empty($id_cat)) $query->where('id_cat', '=', $id_cat);
        if (!empty($id_item)) $query->where('id_item', '=', $id_item);
        $items = $query
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10);
        return view('product.sub.man', ['items' => $items]);
    }

    public function editSub($com, $act, $type, Request $request)
    {
        $id = $request->id;
        $item = [];
        $gallery = [];
        if (!empty($id)) {
            $item = ProductSubModel::select('*')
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
        return view('product.sub.add', ['item' => $item, 'gallery' => $gallery]);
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
                if (ProductSubModel::where('id', $id)->where('type', $type)->update($data)) {
                    /* LOG */
                    $this->log('Update Product',$data,ProductSubModel::class);
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->sub->images)) {
                        foreach ($this->configType->$type->categories->sub->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(ProductSubModel::class, $request, $file, $cropFile, $id, 'product', $key);
                            } else {
                                $this->insertImge(ProductSubModel::class, $request, $file, $id, 'product', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->sub->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id, $com, $type, $type, 'product');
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
                $itemSave = ProductSubModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    /* LOG */
                    $this->log('Update Product',$data,ProductSubModel::class);
                    /* IMAGE */
                    if (!empty($this->configType->$type->categories->sub->images)) {
                        foreach ($this->configType->$type->categories->sub->images as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            $cropFile = $request->{"cropFile-$key"};
                            if (!empty($cropFile)) {
                                $this->insertImgeCrop(ProductSubModel::class, $request, $file, $cropFile, $id_insert, 'product', $key);
                            } else {
                                $this->insertImge(ProductSubModel::class, $request, $file, $id_insert, 'product', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->categories->sub->gallery_categories)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id_insert, $com, $type, $type, 'product');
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
            $row = ProductSubModel::select('*')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                /* LOG */
                $this->log('Delete Product',$row,ProductSubModel::class);
                ProductSubModel::where('id', $id)->delete();
            }
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);
            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = ProductSubModel::select('*')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    /* LOG */
                    $this->log('Delete Product',$row,ProductSubModel::class);
                    ProductSubModel::where('id', $id)->delete();
                }
            }
        }
        response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
    }
    /* Sub */
    public function man($com, $act, $type, Request $request)
    {
        $time = (isset($request->time)) ? htmlspecialchars($request->time) : '';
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
        if ($request->isMethod('get') && !empty($request->id_sub)) {
            $id_sub = $request->id_sub;
        }
        $query = ProductModel::where('type', $type);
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
        $items = $query->orderBy('numb', 'asc')->orderBy('id', 'desc')->paginate(10);
        if ($items->currentPage() > $items->lastPage()) {
            return redirect($request->fullUrlWithQuery(['page' => $items->lastPage()]));
        }
        return view('product.man.man', ['items' => $items]);
    }

    public function edit($com, $act, $type, Request $request)
    {
        $id = $request->query('id') ?? '';
        $item = [];
        $gallery = [];
        $propertieslist = [];
        $propertiescard = [];
        $options2 = [];
        if (!empty($id)) {
            $item = ProductModel::where('id', $id)->orderBy('numb', 'asc')->first();
            $options2 = $item['options2'];
        }
        if (!empty($this->configType->$type->gallery) && $item) {
            $gallery = $item->getPhotos('product')->orderBy('numb', 'asc')->get();
        }
        if (!empty($this->configType->$type->properties)) {
            $query = PropertiesListModel::where('type', $type);
            if (!empty(config('type.categoriesProperties')) && !empty($item['id_list'])) $query->whereRaw("FIND_IN_SET(?,id_list)", [$item['id_list']]);
            $propertieslist = $query->orderBy('numb', 'asc')->get();
            $propertiescard = ProductPropertiesModel::where('id_parent', $id)->orderBy('id', 'asc')->get();
        }
        return view('product.man.add', compact('item', 'gallery', 'propertieslist', 'propertiescard', 'options2'));
    }

    public function save($com, $act, $type, Request $request)
    {
        if (!empty($request->csrf_token)) {
            /* Post dữ liệu */
            $message = '';
            $response = array();
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $options2 = ProductModel::find($id)?->options2 ?? [];
            $data = (!empty($request->data)) ? $request->data : null;
            $dataTags = (!empty($request->input('dataTags'))) ? $request->input('dataTags') : null;
            $dataSuggest = (!empty($request->input('dataSuggest'))) ? $request->input('dataSuggest') : null;
            $buildSchema = !empty($request->has('build-schema'));
            $dataSchema = (!empty($request->input('dataSchema'))) ? $request->input('dataSchema') : null;
            $dataProperties = (!empty($request->input('properties'))) ? $request->input('properties') : null;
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
                if (!empty($this->configType->$type->group)) {
                    $data['id_list'] = !empty($data['id_list']) ? implode(",", $data['id_list']) : '';
                    $data['id_cat'] = !empty($data['id_cat']) ? implode(",", $data['id_cat']) : '';
                    $data['id_item'] = !empty($data['id_item']) ? implode(",", $data['id_item']) : '';
                    $data['id_sub'] = !empty($data['id_sub']) ? implode(",", $data['id_sub']) : '';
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
                $data['regular_price'] = (!empty($data['regular_price']) && $data['regular_price'] != '') ? str_replace(",", "", $data['regular_price']) : 0;
                $data['sale_price'] = (!empty($data['sale_price']) && $data['sale_price'] != '') ? str_replace(",", "", $data['sale_price']) : 0;
                $data['discount'] = (!empty($data['discount']) && $data['discount'] != '') ? $data['discount'] : 0;
                $data['type'] = $type;
            }
            if (!empty($dataProperties)) {
                $values = [];
                $key = [];
                foreach ($dataProperties as $k => $array) {
                    $values = array_merge($values, $array);
                    $key[] = $k;
                }
                sort($values);
                sort($key);
                $data['properties'] = implode(",", $values);
                $data['list_properties'] = implode(",", $key);
            } else {
                $data['properties'] = "";
                $data['list_properties'] = "";
            }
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
                if (ProductModel::where('id', $id)->where('type', $type)->update($data)) {
                    $this->log('Update Product',$data,ProductModel::class);
                    if (!empty($this->configType->$type->tags)) {
                        $this->insertTags(ProductTagsModel::class, $request, $dataTags, $id, $type);
                    }
                    /* Options2 */
                    if (!empty($this->configType->$type->options2)) {
                        foreach ($this->configType->$type->options2 as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            if (!empty($file) && class_exists(ProductModel::class)) {
                                $photoUpdate = array();
                                $filename =  Func::nameImg($file->getClientOriginalName());
                                if ($file->storeAs('file', $filename)) {
                                    $row = ProductModel::select('options2')->where('id', $id)->first();
                                    $row_options2 = $row['options2'] ?? [];
                                    $row_options2[$key] = $filename;
                                    $photoUpdate['options2'] = $row_options2;
                                    ProductModel::where('id', $id)->update($photoUpdate);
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
                                $this->insertImgeCrop(ProductModel::class, $request, $file, $cropFile, $id, 'product', $key);
                            } else {
                                $this->insertImge(ProductModel::class, $request, $file, $id, 'product', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->gallery)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;

                        $this->insertImges(GalleryModel::class, $request, $files, $id, $com, $type, $type, 'product');
                    }
                    /* SEO */
                    if (!empty($this->configType->$type->seo)) {
                        $this->insertSeo($com, $act, $type, $id, $dataSeo);
                    }
                    /* Schema */
                    if (!empty($this->configType->$type->schema)) {
                        $this->insertSchema(ProductModel::class, ProductListModel::class, $com, $act, $type, $id, $data, $dataSeo, $buildSchema, $dataSchema);
                    }
                    /* SLUG */
                    if (!empty($this->configType->$type->slug)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id, $dataSlug);
                    }
                    /* properties */
                    if (!empty($this->configType->$type->properties)) {
                        $propertiescard = (!empty($request->propertiescard)) ? $request->propertiescard : null;
                        $this->insertProperties(ProductPropertiesModel::class,  $propertiescard, $id, $type);
                    }
                    return $this->linkRequest($com, 'man', $type, $id, $request);
                } else {
                    return transfer(__('admin.capnhatdulieuthatbai'), true, linkReferer());
                }
            } else {
                $data['date_created'] = time();
                $itemSave = ProductModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    $this->log('Create Product',$data,ProductModel::class);
                    if (!empty($this->configType->$type->tags)) {
                        $this->insertTags(ProductTagsModel::class, $request, $dataTags, $id_insert, $type);
                    }
                    /* Options2 */
                    if (!empty($this->configType->$type->options2)) {
                        foreach ($this->configType->$type->options2 as $key => $photo) {
                            $file = $request->file('file-' . $key);
                            if (!empty($file) && class_exists(ProductModel::class)) {
                                $photoUpdate = array();
                                $filename =  Func::nameImg($file->getClientOriginalName());
                                if ($file->storeAs('file', $filename)) {
                                    $row = ProductModel::select('options2')->where('id', $id_insert)->first();
                                    $row_options2 = $row['options2'] ?? [];
                                    $row_options2[$key] = $filename;
                                    $photoUpdate['options2'] = $row_options2;
                                    ProductModel::where('id', $id_insert)->update($photoUpdate);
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
                                $this->insertImgeCrop(ProductModel::class, $request, $file, $cropFile, $id_insert, 'product', $key);
                            } else {
                                $this->insertImge(ProductModel::class, $request, $file, $id_insert, 'product', $key);
                            }
                        }
                    }
                    /* ALBUM */
                    if (!empty($this->configType->$type->gallery)) {
                        $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                        $this->insertImges(GalleryModel::class, $request, $files, $id_insert, $com, $type, $type, 'product');
                    }
                    /* SEO */
                    if (!empty($this->configType->$type->seo)) {
                        $this->insertSeo($com, $act, $type, $id_insert, $dataSeo);
                    }
                    /* Schema */
                    if (!empty($this->configType->$type->schema)) {
                        $this->insertSchema(ProductModel::class, ProductListModel::class, $com, $act, $type, $id_insert, $data, $dataSeo, $buildSchema, $dataSchema);
                    }
                    /* SLUG */
                    if (!empty($this->configType->$type->slug)) {
                        foreach (config('app.slugs') as $k => $v) {
                            $dataSlug['slug' . $k] = $data['slug' . $k];
                            $dataSlug['name' . $k] = $data['name' . $k];
                        }
                        $this->insertSlug($com, $act, $type, $id_insert, $dataSlug);
                    }
                    /* properties */
                    if (!empty($this->configType->$type->properties)) {
                        $propertiescard = (!empty($request->propertiescard)) ? $request->propertiescard : null;
                        $this->insertProperties(ProductPropertiesModel::class,  $propertiescard, $id_insert, $type);
                    }
                    return $this->linkRequest($com, $act, $type, $id_insert, $request);
                } else {
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
                }
            }
        }
    }

    public function delete($com, $act, $type, Request $request)
    {
        if (!empty($request->id)) {
            $id = $request->id;
            $row = ProductModel::select('*')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                $this->log('Delete Product',$row,ProductModel::class);
                ProductModel::where('id', $id)->delete();
            }
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);
            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = ProductModel::select('*')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    $this->log('Delete Product',$row,ProductModel::class);
                    ProductModel::where('id', $id)->delete();
                }
            }
        }
        response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
    }

    /* Photo */
    public function manPhoto($com, $act, $type, Request $request)
    {
        $id = $request->id_product;
        $row = ProductModel::select('id', 'properties', 'list_properties')
            ->where('type', $type)
            ->where('id', $id)
            ->first();
        $arrayID = explode(',', $row['properties']);
        $id_product = $row['id'];
        $items = PropertiesListModel::whereRaw("FIND_IN_SET(?,status)", ['photo'])->get()->map(fn($v) =>  $v->getProperties()->whereIn('id',  $arrayID)->get());
        $arrays = array();
        foreach ($items as $key => $list) {
            foreach ($list as $k => $value) {
                $arrays[$value['id_list']][] = $value['id'];
            }
        }
        $combined_array = array();
        if (!empty($arrays)) {
            function combine_arrays($arrays, &$combined_array, $current_array = array())
            {
                if (count($arrays) == 0) {
                    $combined_array[] = $current_array;
                } else {
                    $current_options = array_shift($arrays);
                    foreach ($current_options as $option) {
                        $temp_array = $current_array;
                        $temp_array[] = $option;
                        combine_arrays($arrays, $combined_array, $temp_array);
                    }
                }
            }
            combine_arrays($arrays, $combined_array);
        }
        return view('product.photo.man', ['items' => $combined_array, 'id_product' => $id_product]);
    }

    public function editPhoto($com, $act, $type, Request $request)
    {
        $id_product = $request->id_product;
        $id_properties = $request->id_properties;
        $gallery = GalleryModel::select('*')
            ->where('com', $com)
            ->where('type', $type)
            ->where('type_parent', $type)
            ->where('id_parent', $id_product)
            ->where('id_properties', $id_properties)
            ->orderBy('numb', 'asc')
            ->get();
        return view('product.photo.add', ['gallery' => $gallery]);
    }

    public function savePhoto($com, $act, $type, Request $request)
    {
        if (!empty($request->csrf_token)) {
            /* Post dữ liệu */
            $id_product = (!empty($request->id_product)) ? htmlspecialchars($request->id_product) : 0;
            $id_properties = (!empty($request->id_properties)) ? htmlspecialchars($request->id_properties) : '';

            if (!empty($id_properties) && !empty($id_product)) {
                $files = (!empty($request->file('files'))) ? $request->file('files') : null;
                if (!empty($files)) {
                    $this->insertImgesProperties(GalleryModel::class, $request, $files, $id_product, $id_properties, $com, $type, $type, 'product');
                    return transfer(__('admin.capnhatdulieuthanhcong'), true, linkReferer());
                } else {
                    return transfer(__('admin.capnhatdulieuthatbai'), false, linkReferer());
                }
            }
        }
    }

    /* Album */
    public function manAlbum($com, $act, $type, Request $request)
    {
        $id_parent = (!empty($request->id_parent)) ? htmlspecialchars($request->id_parent) : 0;
        $gallery = (!empty($request->gallery)) ? htmlspecialchars($request->gallery) : $type;
        $items = GalleryModel::select('*')
            ->where('type', $gallery)
            ->where('type_parent', $type)
            ->where('id_parent', $id_parent)
            ->paginate(10);
        return view('product.album.man', ['items' => $items, 'gallery' => $gallery, 'id_parent' => $id_parent]);
    }

    public function editAlbum($com, $act, $type, Request $request)
    {
        $id_parent = (!empty($request->id_parent)) ? htmlspecialchars($request->id_parent) : 0;
        $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
        $gallery = (!empty($request->gallery)) ? htmlspecialchars($request->gallery) : $type;
        if (!empty($id)) {
            $item = GalleryModel::select('*')
                ->where('type', $gallery)
                ->where('type_parent', $type)
                ->where('id_parent', $id_parent)
                ->where('id', $id)
                ->orderBy('numb', 'asc')
                ->first();
            return view('product.album.edit', ['item' => $item, 'gallery' => $gallery, 'id_parent' => $id_parent]);
        } else {
            return view('product.album.add', ['gallery' => $gallery, 'id_parent' => $id_parent]);
        }
    }

    public function saveAlbum($com, $act, $type, Request $request)
    {
        if (!empty($request->csrf_token)) {
            /* Post dữ liệu */
            $id_parent = (!empty($request->id_parent)) ? htmlspecialchars($request->id_parent) : 0;
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $gallery = (!empty($request->gallery)) ? htmlspecialchars($request->gallery) : $type;
            $data = (!empty($request->data)) ? $request->data : null;
            $dataMultiTemp = (!empty($request->dataMultiTemp)) ? $request->dataMultiTemp : null;
            if ($id) {
                if ($data) {
                    foreach ($data as $column => $value) {
                        $data[$column] = htmlspecialchars(Func::sanitize($value));
                    }

                    if (!empty($request->status)) {
                        $status = '';
                        foreach ($request->status as $attr_column => $attr_value) if ($attr_value != "") $status .= $attr_column . ',';
                        $data['status'] = (!empty($status)) ? rtrim($status, ",") : "";
                    } else {
                        $data['status'] = "";
                    }
                }
                if (GalleryModel::where('id', $id)->where('type', $type)->update($data)) {
                    $file = $request->file('file');
                    $this->insertImge(GalleryModel::class, $request, $file, $id, 'product');
                    return transfer(__('admin.capnhatdulieuthanhcong'), true, url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['gallery' => $gallery, 'id_parent' => $id_parent, 'page' => $request->page]));
                }
            } else {
                $dataMulti = array();
                $errors = false;
                for ($i = 0; $i < count($dataMultiTemp); $i++) {
                    $dataMulti = $dataMultiTemp[$i];
                    if (!empty($request->file('file' . $i))) {
                        $dataMulti['type'] = $gallery;
                        $dataMulti['type_parent'] = $type;
                        $dataMulti['id_parent'] = $id_parent;
                        $dataMulti['com'] = 'product';
                        $dataMulti['status'] = implode(",", array_keys($dataMulti['status']));
                        $itemSave = GalleryModel::create($dataMulti);
                        if (!empty($itemSave)) {
                            $id_insert = $itemSave->id;
                            $file = (!empty($request->file('file' . $i))) ? $request->file('file' . $i) : null;
                            $this->insertImge(GalleryModel::class, $request, $file, $id_insert, 'product');
                            unset($dataMulti);
                        } else {
                            $errors = true;
                        }
                    }
                }
                if (!empty($errors)) {
                    return transfer(__('admin.capnhatdulieuthatbai'), false, linkReferer());
                } else {
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['gallery' => $gallery, 'id_parent' => $id_parent, 'page' => $request->page]));
                }
            }
        }
    }

    public function deleteAlbum($com, $act, $type, Request $request)
    {
        /* Post dữ liệu */
        if (!empty($request->id)) {
            $id = $request->id;
            $row = GalleryModel::select('id', 'photo')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                GalleryModel::where('id', $id)->delete();
            }
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);

            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = GalleryModel::select('id', 'photo')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    GalleryModel::where('id', $id)->delete();
                }
            }
        }
        return transfer(__('admin.xoaddulieuthanhcong'), true, linkReferer());
    }

    /* Excel */

    public function manExport($com, $act, $type, Request $request)
    {
        $rows = ProductModel::select('*')
            ->where('type', $type)
            ->orderBy('numb', 'asc')
            ->get();
        $array_columns = array(
            'numb' => 'STT',
            'code' => __('admin.masanpham'),
            'name'.$this->locale => __('admin.tensanpham'),
            'regular_price' => __('admin.gia'),
            'desc'.$this->locale => __('admin.mota')
        );
        $array_width = [5, 10, 20, 20, 50];
        // Tạo một đối tượng spreadsheet mới
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Thêm đoạn văn bản vào 3 dòng đầu tiên
        $sheet->setCellValue('A1', __('admin.congtyabc'));
        $sheet->setCellValue('A2', __('admin.danhsachsanpham'));
        $sheet->setCellValue('A3', __('admin.ngayxuat') . ': ' . date('Y-m-d'));
        // Gộp các ô cho đoạn văn bản
        $sheet->mergeCells('A1:E1');
        $sheet->mergeCells('A2:E2');
        $sheet->mergeCells('A3:E3');
        // Áp dụng kiểu dáng cho đoạn văn bản
        $textStyle = [
            'font' => [
                'bold' => true,
                'size' => 14,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];
        $sheet->getStyle('A1:E1')->applyFromArray($textStyle);
        $sheet->getStyle('A2:E2')->applyFromArray($textStyle);
        $sheet->getStyle('A3:E3')->applyFromArray($textStyle);
        // Tiêu đề
        $rowIndex = 4;
        $colIndex = 'A';
        foreach ($array_columns as  $cellValue) {
            $sheet->setCellValue($colIndex . $rowIndex, $cellValue);
            $colIndex++;
        }
        // Điền dữ liệu vào sheet bắt đầu từ dòng thứ tư
        $rowIndex = 5;
        $num = 1;
        foreach ($rows as $product) {
            $colIndex = 'A';
            foreach ($array_columns as $k => $cellValue) {
                if ($k == 'numb') {
                    $sheet->setCellValue($colIndex . $rowIndex, $num);
                } else {
                    $sheet->setCellValue($colIndex . $rowIndex, $product[$k]);
                }
                $colIndex++;
            }
            $num++;
            $rowIndex++;
        }
        // Áp dụng kiểu dáng cho tiêu đề
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF4CAF50'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];
        $sheet->getStyle('A4:E4')->applyFromArray($headerStyle);
        // Áp dụng kiểu dáng cho dữ liệu
        $dataStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrap' => true
            ],
        ];
        $sheet->getStyle('A5:E' . ($rowIndex - 1))->applyFromArray($dataStyle)->getAlignment()->setWrapText(true);
        // Thiết lập độ rộng cột
        foreach (range('A', 'E') as $k => $columnID) {
            $sheet->getColumnDimension($columnID)->setWidth($array_width[$k]);
        }
        // Thiết lập header để tải xuống file Excel
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="danh_sach_san_pham.xlsx"');
        header('Cache-Control: max-age=0');
        // Tạo đối tượng writer để ghi file Excel
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function manImport($com, $act, $type, Request $request)
    {
        $file = $request->file('file-excel');
        $file_type = $file->getClientMimeType();
        if ($file_type == "application/vnd.ms-excel" || $file_type == "application/x-ms-excel" || $file_type == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet") {
            $inputFileName = time() . $file->getClientOriginalName();
            $file->storeAs('file', $inputFileName);
            $helper = new Sample();
            $spreadsheet = IOFactory::load('upload/file/' . $inputFileName);
            $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
            foreach ($sheetData as $k => $row) {
                $data = array();
                if ($k > 4) {
                    $data['code'] = $row['B'];
                    $data['name'.$this->locale] = $row['C'];
                    $data['regular_price'] = $row['D'];
                    $data['desc'.$this->locale] = $row['E'];
                    $slugvi  = Func::changeTitle($data['name'.$this->locale]);
                    $row = ProductModel::select('id')
                        ->where('slug'.$this->locale, $slugvi)
                        ->first();

                    if (!empty($row)) {
                        ProductModel::where('id', $row['id'])->update($data);
                    } else {
                        $data['type'] = $type;
                        $data['status'] = 'hienthi';
                        $data['date_created'] = time();
                        ProductModel::create($data);
                    }
                }
            }
            if (File::exists(upload('file', $inputFileName, true))) {
                File::delete(upload('file', $inputFileName, true));
            }
            return transfer(__('admin.importdulieuthanhcong'), true, linkReferer());
        } else {
            return transfer(__('admin.filedulieukhongdung'), false, linkReferer());
        }
    }
}
