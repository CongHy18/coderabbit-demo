<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Traits;

use Illuminate\Support\Arr;
use NASANICORE\Core\Support\Facades\File;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Core\Support\Facades\Validator;
use NASANICORE\Models\PhotoModel;
use NASANICORE\Models\SeoModel;
use NASANICORE\Models\SettingModel;
use NASANICORE\Models\SlugModel;
use NASANICORE\Models\ProductPropertiesModel;
use NASANICORE\Models\GalleryModel;
use NASANICORE\Models\LinkModel;
use NASANICORE\Models\UserLogModel;
use NASANICORE\Core\Support\Facades\Auth;
use DB;

trait TraitSave
{
    private function insertTags($model = null, $request = null, $dataTags = null, $id = 0, $type = ''): void
    {
        if ($dataTags) {
            $model::where('id_parent', $id)->delete();
            foreach ($dataTags as $v) {
                $dataTag = array();
                $dataTag['id_parent'] = $id;
                $dataTag['id_tags'] = $v;
                $model::create($dataTag);
            }
        } else {
            $model::where('id_parent', $id)->delete();
        }
    }

    private function insertImge($model = null,$request = null,$file = null,$id = 0,$path = 'photo',$field = 'photo'): void
    {
        if (empty($file) || !class_exists($model) || (int)$id <= 0) {
            return;
        }
        // Lấy folder theo ngày
        $storeDir = $this->getDateFolder($path);
        $filename = Func::nameImg($file->getClientOriginalName());
        if ($file->storeAs($storeDir, $filename)) {
            $row = $model::select($field)->where('id', $id)->first();
            if (!empty($row) && !empty($row[$field])) {
                $oldRelative = ltrim((string)$row[$field], '/');
                $oldFileRelativePath = (strpos($oldRelative, '/') !== false)
                    ? rtrim($path, '/') . '/' . $oldRelative
                    : rtrim($path, '/') . '/' . $oldRelative;
                $oldFullPath = upload($oldFileRelativePath, '', true);
            }
            $model::where('id', $id)->update([
                $field => $storeDir . '/' . $filename
            ]);
        }
    }


    private function insertImgeCrop($model = null,$request = null,$file = null,$cropFile = '',$id = 0,$path = 'photo',$field = 'photo'): void
    {
        if (empty($cropFile) || !class_exists($model) || (int)$id <= 0) {
            return;
        }

        $row = $model::select($field)->where('id', $id)->first();
        if (empty($row)) {
            return;
        }

        // Folder theo ngày
        $dateFolder = $this->getDateFolder($path);    
      
        if (filter_var($cropFile, FILTER_VALIDATE_URL)) {
            $path = parse_url($cropFile, PHP_URL_PATH);
            $parts = explode('/upload/', $path, 2);
            $afterUpload = $parts[1] ?? '';
            $model::where('id', $id)->update([
                $field => $afterUpload
            ]);
            return;
        } 
        // Tạo filename
        if (!empty($file)) {
            $filename = Func::nameImg($file->getClientOriginalName());
        } else {
            $filename = Func::nameImgCrop($row[$field]);
        }

        $oldRelative = ltrim((string)$row[$field], '/');
        if (!empty($oldRelative)) {
            $oldFileRelativePath = (strpos($oldRelative, '/') !== false)
                ? trim($path, '/') . '/' . $oldRelative
                : trim($path, '/') . '/' . $oldRelative;

            $oldFullPath = upload($oldFileRelativePath, '', true);
        }

        // Decode base64 crop
        $image = preg_replace('#^data:image/\w+;base64,#i', '', $cropFile);
        $image = str_replace(' ', '+', $image);
        $imageData = base64_decode($image);

        if ($imageData === false) {
            return;
        }

        $fullFilePath = 'upload/'.$dateFolder . '/' . $filename;

        // Lưu file
        file_put_contents($fullFilePath, $imageData);

        // Update DB: lưu relative path theo ngày
        $model::where('id', $id)->update([
            $field => $dateFolder . '/' . $filename
        ]);
    }

   private function insertImges($model = null,$request = null,$files = null,$id = 0,$com = '',$type = '',$type_parent = '',$path = 'photo',$field = 'photo'): void
    {
        if (empty($files) || !class_exists($model) || empty($request)) {
            return;
        }
      
        $dateFolder = $this->getDateFolder($path);
       

        $numbs   = (array) $request->input('numb-filer', []);
        $nameVi  = (array) $request->input('name-filer-vi', []);
        $nameEn  = (array) $request->input('name-filer-en', []);
  

        $count = is_countable($files) ? count($files) : 0;

        for ($i = 0; $i < $count; $i++) {
            if (empty($files[$i]) || empty($numbs[$i])) {
                continue;
            }

            $filename = Func::nameImg($files[$i]->getClientOriginalName());

            // Lưu file vào folder YYYY/MM/DD
            if ($files[$i]->storeAs($dateFolder, $filename)) {

                $photoUpdate = [];
                // Lưu DB dạng relative path: YYYY/MM/DD/filename
                $photoUpdate[$field] = $dateFolder . '/' . $filename;

                $photoUpdate['com']    = $com;
                $photoUpdate['type']   = $type;
                $photoUpdate['status'] = 'hienthi';

                if (!empty($type_parent)) {
                    $photoUpdate['type_parent'] = $type_parent;
                }

                if (!empty($id)) {
                    $photoUpdate['id_parent'] = $id;
                }

                // numb
                $photoUpdate['numb'] = $numbs[$i];

                // name vi/en
                if (!empty($nameVi[$i])) {
                    $photoUpdate['namevi'] = $nameVi[$i];
                }
                if (!empty($nameEn[$i])) {
                    $photoUpdate['nameen'] = $nameEn[$i];
                }

                $model::create($photoUpdate);
            }
        }
    }

    private function insertImgesProperties($model = null,$request = null,$files = null,$id = 0,$id_properties = 0,$com = '',$type = '',$type_parent = '',$path = 'photo',$field = 'photo'): void
    {
        if (empty($files) || !class_exists($model) || empty($request)) {
            return;
        }

        $dateFolder = $this->getDateFolder($path);
        $numbs  = (array) $request->input('numb-filer', []);
        $nameVi = (array) $request->input('name-filer-vi', []);
        $nameEn = (array) $request->input('name-filer-en', []);
        $count = is_countable($files) ? count($files) : 0;

        for ($i = 0; $i < $count; $i++) {
            if (empty($files[$i])) {
                continue;
            }
            $filename = Func::nameImg($files[$i]->getClientOriginalName());
            if ($files[$i]->storeAs($dateFolder, $filename)) {

                $photoUpdate = [];
                $photoUpdate[$field] = $dateFolder . '/' . $filename;
                $photoUpdate['com']    = $com;
                $photoUpdate['type']   = $type;
                $photoUpdate['status'] = 'hienthi';

                if (!empty($type_parent)) {
                    $photoUpdate['type_parent'] = $type_parent;
                }
                if (!empty($id)) {
                    $photoUpdate['id_parent'] = $id;
                }
                if (!empty($id_properties)) {
                    $photoUpdate['id_properties'] = $id_properties;
                }

                // numb (nếu thiếu thì fallback = $i+1 hoặc 0 tùy bạn)
                if (!empty($numbs[$i])) {
                    $photoUpdate['numb'] = $numbs[$i];
                } else {
                    $photoUpdate['numb'] = $i + 1; // hoặc 0 nếu bạn muốn
                }

                if (!empty($nameVi[$i])) {
                    $photoUpdate['namevi'] = $nameVi[$i];
                }
                if (!empty($nameEn[$i])) {
                    $photoUpdate['nameen'] = $nameEn[$i];
                }

                $model::create($photoUpdate);
            }
        }
    }

   private function insertImgesPhoto($model = null,$request = null,$files = null,$com = '',$type = '',$path = 'photo',$field = 'photo'): void
    {
        if (empty($files) || !class_exists($model) || empty($request)) {
            return;
        }

        $dateFolder = $this->getDateFolder($path);
        $numbs  = (array) $request->input('numb-filer', []);
        $nameVi = (array) $request->input('name-filer-vi', []);
        $nameEn = (array) $request->input('name-filer-en', []);

        $count = is_countable($files) ? count($files) : 0;

        for ($i = 0; $i < $count; $i++) {
            if (empty($files[$i])) {
                continue;
            }

            $filename = Func::nameImg($files[$i]->getClientOriginalName());

            if ($files[$i]->storeAs($dateFolder, $filename)) {

                $photoUpdate = [];
                // Lưu DB: YYYY/MM/DD/filename
                $photoUpdate[$field] = $dateFolder . '/' . $filename;

                $photoUpdate['com']    = $com;
                $photoUpdate['type']   = $type;
                $photoUpdate['status'] = 'hienthi';

                // numb (fallback nếu thiếu)
                if (!empty($numbs[$i])) {
                    $photoUpdate['numb'] = $numbs[$i];
                } else {
                    $photoUpdate['numb'] = $i + 1; // hoặc 0 tùy logic của bạn
                }

                if (!empty($nameVi[$i])) {
                    $photoUpdate['namevi'] = $nameVi[$i];
                }
                if (!empty($nameEn[$i])) {
                    $photoUpdate['nameen'] = $nameEn[$i];
                }

                $model::create($photoUpdate);
            }
        }
    }

    private function insertSlug($com = '', $act = '', $type = '', $id = 0, $dataSlug = array(), $controller = ''): void
    {
        SlugModel::where('id_parent', $id)->where('com', $com)->where('type', $type)->where('act', $act)->delete();
        if (!empty($controller)) {
            $dataSlug['controller'] = $controller;
        } else {
            $dataSlug['controller'] = '\\' . str_replace('Admin', 'Web', get_class($this));
        }
        $dataSlug['model'] = convertToModelClass($com);
        $dataSlug['id_parent'] = $id;
        $dataSlug['com'] = $com;
        $dataSlug['act'] = $act;
        $dataSlug['type'] = $type;
        SlugModel::create($dataSlug);
        Func::writeJson();
    }

    protected function getSeo($request)
    {
        $dataSeo = (!empty($request->dataSeo)) ? $request->dataSeo : null;
        $metaIndex = $request->metaindex ?: 'index';
        $metaOrder = $request->metaorder ?: [];
        if ($dataSeo) {
            foreach ($dataSeo as $column => $value) {
                $dataSeo[$column] = htmlspecialchars(Func::sanitize($value));
            }
        }
        $dataSeo['meta'] = json_encode(['metaindex' => $metaIndex, 'metaorder' => Arr::join($metaOrder, ',')]);
        return $dataSeo;
    }

    private function insertSeo($com = '', $act = '', $type = '', $id = 0, $dataSeo = array()): void
    {
        SeoModel::where('id_parent', $id)->where('com', $com)->where('type', $type)->where('act', $act)->delete();
        $dataSeo['id_parent'] = $id;
        $dataSeo['com'] = $com;
        $dataSeo['act'] = $act;
        $dataSeo['type'] = $type;
        SeoModel::create($dataSeo);
    }

    private function insertSchema(
    $model = null,
    $modelParent = null,
    $com = '',
    $act = '',
    $type = '',
    $id = 0,
    $data = [],
    $dataSeo = [],
    $buildSchema = [],
    $dataSchema = []
    ): void
    {
        // Helper lấy string an toàn
        $safeString = function ($value, string $default = ''): string {
            if ($value === null) return $default;
            if (is_array($value) || is_object($value)) return $default;
            return trim((string) $value);
        };

        if (!empty($buildSchema)) {

            // Lấy ảnh 1 lần (không cần query trong mỗi ngôn ngữ)
            $img_pro = null;
            if (class_exists($model)) {
                $img_pro = $model::select('id', 'photo')
                    ->where('id', (int)$id)
                    ->where('type', $type)
                    ->first();
            }

            $photo = $img_pro?->photo ?? ($img_pro['photo'] ?? '');
            $url_img_pro = [];
            if (!empty($photo)) {
                // DB đang lưu YYYY/MM/DD/file.ext thì upload('product', $photo) phải xử lý được
                $url_img_pro[] = upload($photo);
            }

            $price = !empty($data['sale_price']) ? $data['sale_price'] : ($data['regular_price'] ?? '');

            $setting = SettingModel::first();

            foreach (config('app.slugs') as $k => $v) {

                // Brand/List name
                $name_list = '';
                $id_list = (int)($data['id_list'] ?? 0);

                if ($id_list > 0 && class_exists($modelParent)) {
                    $pro_list = $modelParent::select('id', "name$k")
                        ->where('id', $id_list)
                        ->where('type', $type)
                        ->first();

                    $name_list = $safeString($pro_list?->{"name$k"} ?? ($pro_list["name$k"] ?? ''), '');
                }

                // URL theo ngôn ngữ: vi/en dùng slug tương ứng, còn lại fallback slugvi
                $slugKey = ($k === 'vi' || $k === 'en') ? ('slug' . $k) : 'slugvi';
                $url_pro = $safeString($data[$slugKey] ?? '', '');

                // Name / Description an toàn
                $name = $safeString($data['name' . $k] ?? '', '');
                $description = $safeString($dataSeo['description' . $k] ?? '', '');

                // Author name an toàn
                $author = $safeString($setting?->{"name$k"} ?? ($setting["name$k"] ?? ''), '');

                $dataSchema['schema' . $k] = \View::render('component.schema.product', [
                    'id_pro'      => (int)$id,
                    'name'        => $name,
                    'image'       => $url_img_pro,         
                    'description' => $description,         
                    'code_pro'    => $safeString($data['code'] ?? '', ''),
                    'name_brand'  => $name_list,
                    'name_author' => $author,
                    'url'         => $url_pro,
                    'price'       => $price,
                ]);
            }

            foreach ($dataSchema as $col => $schema) {
                $schema = trim((string)$schema);

                // 1) Nếu schema đang bị json_encode thành JSON string => decode 1 lần để lấy chuỗi JSON thật
                $maybeString = json_decode($schema, true);
                if (json_last_error() === JSON_ERROR_NONE && is_string($maybeString)) {
                    $schema = $maybeString; // giờ là JSON text thật (không còn bọc "...")
                }

                // 2) Nếu schema là JSON object/array hợp lệ => pretty print
                $decoded = json_decode($schema, true);
                if (json_last_error() === JSON_ERROR_NONE && (is_array($decoded) || is_object($decoded))) {
                    $dataSchema[$col] = json_encode(
                        $decoded,
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
                    );
                } else {
                    // 3) Không hợp lệ => tuyệt đối KHÔNG json_encode lại (tránh double-encode)
                    $dataSchema[$col] = $schema;
                }
            }

        } else {
            // Không build schema: chỉ encode an toàn để lưu DB
            if (!empty($dataSchema)) {
                foreach ($dataSchema as $column => $value) {
                    $dataSchema[$column] = htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                }
            }
        }

        SeoModel::where('id_parent', (int)$id)
            ->where('com', $com)
            ->where('act', $act)
            ->where('type', $type)
            ->update($dataSchema);
    }


   private function insertSchemaNews(
    $model = null,
    $com = '',
    $act = '',
    $type = '',
    $id = 0,
    $data = [],
    $dataSeo = [],
    $buildSchema = [],
    $dataSchema = []
    ): void
    {
        if (!class_exists($model) || (int)$id <= 0) {
            return;
        }
        // helper string an toàn
        $safeString = function ($value, string $default = ''): string {
            if ($value === null) return $default;
            if (is_array($value) || is_object($value)) return $default;
            return trim((string)$value);
        };
        // helper normalize json để tránh double-encode
        $normalizeJson = function (string $schema): string {
            $schema = trim($schema);
            // nếu đang là JSON string (bị bọc "....") => decode 1 lần
            $maybeString = json_decode($schema, true);
            if (json_last_error() === JSON_ERROR_NONE && is_string($maybeString)) {
                $schema = $maybeString;
            }
            // nếu là JSON object/array => pretty print
            $decoded = json_decode($schema, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return json_encode(
                    $decoded,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
                );
            }
            // không hợp lệ => trả nguyên văn, không encode thêm
            return $schema;
        };

        if (!empty($buildSchema)) {

            // Lấy dữ liệu 1 lần
            $img_news = $model::select('id', 'photo', 'date_created', 'created_at', 'updated_at')
                ->where('id', (int)$id)
                ->where('type', $type)
                ->first();

            $logo = PhotoModel::select('id', 'photo')
                ->where('type', 'logo')
                ->first();

            $setting = SettingModel::first();
            $newsPhoto = $img_news?->photo ?? ($img_news['photo'] ?? '');
            $logoPhoto = $logo?->photo ?? ($logo['photo'] ?? '');
            $url_img_news = !empty($newsPhoto) ? upload($newsPhoto) : '';
            $logo_schema  = !empty($logoPhoto) ? upload($logoPhoto) : '';
            // thời gian: ưu tiên data['created_at']/['updated_at'], fallback sang record
            $createdAt = $data['created_at'] ?? ($img_news?->created_at ?? null);
            $updatedAt = $data['updated_at'] ?? ($img_news?->updated_at ?? null);
            $createdTs = $createdAt ? \Carbon\Carbon::parse($createdAt)->timestamp : time();
            $updatedTs = $updatedAt ? \Carbon\Carbon::parse($updatedAt)->timestamp : $createdTs;

            foreach (config('app.slugs') as $k => $v) {
                // URL theo ngôn ngữ
                $slugKey = ($k === 'vi' || $k === 'en') ? ('slug' . $k) : 'slugvi';
                $url_news = $safeString($data[$slugKey] ?? ($data['slugvi'] ?? ''), '');
                // Name theo ngôn ngữ
                $name = $safeString($data['name' . $k] ?? ($data['namevi'] ?? ''), '');
                // Author theo ngôn ngữ
                $name_author = $safeString($setting?->{"name$k"} ?? ($setting["name$k"] ?? ''), '');
                // Render schema (khuyến nghị: component.schema.news nên build array + json_encode)
                $schemaText = \View::render('component.schema.news', [
                    'name'       => $name,
                    'image'      => $url_img_news,
                    'ngaytao'    => $createdTs,
                    'ngaysua'    => $updatedTs,
                    'name_author'=> $name_author,
                    'url'        => $url_news,
                    'logo_schema'=> $logo_schema,
                    'url_author' => config('app.asset'), // lưu ý: nếu đang localhost thì Google sẽ cảnh báo URL
                ]);
                $dataSchema['schema' . $k] = $normalizeJson($schemaText);
            }
        } else {
            // Nhánh này chỉ nên dùng khi bạn nhập schema thủ công.
            // Khuyến nghị: lưu raw JSON, không htmlspecialchars khi lưu DB.
            if (!empty($dataSchema)) {
                foreach ($dataSchema as $column => $value) {
                    $dataSchema[$column] = (string)$value;
                }
            }
        }
        SeoModel::where('id_parent', (int)$id)
            ->where('com', $com)
            ->where('act', $act)
            ->where('type', $type)
            ->update($dataSchema);
    }


    private function insertProperties($model = null, $properties = array(), $id = 0, $type = ''): void
    {
        $lang = session()->get('locale-admin')??'vi';
        if (!empty($properties)) {
            $data = array();
            $model::where('id_parent', $id)->delete();
            $data['id_parent'] = $id;
            foreach ($properties['name_properties'] as $k => $v) {
                $arrayId = explode(',',$properties['id_properties'][$k]);
                foreach (config('app.langs') ?? [] as $key => $v){
                    $data['name'.$key] = Func::nameProper($arrayId,$key);
                }
                sort($arrayId);
                $data['id_properties'] = implode(',',$arrayId);
                $data['regular_price'] = (!empty($properties['regular_price'][$k])) ? str_replace(",", "", $properties['regular_price'][$k]) : 0;
                $data['sale_price'] = (!empty($properties['sale_price'][$k])) ? str_replace(",", "", $properties['sale_price'][$k]) : 0;
                $model::create($data);
            }
        } else {
            $row = ProductPropertiesModel::select('id')
                ->where('id_parent', $id)
                ->get();
            foreach ($row as $value) {
                ProductPropertiesModel::where('id', $value['id'])->delete();
                GalleryModel::where('id_parent', $value['id'])->delete();
            }
        }
    }

    private function linkRequest($com = '', $act = '', $type = '', $id = 0, $request = null)
    {
        $params = array();
        if (!empty($id)) {
            $params['id'] = $id;
        }
        if (!empty($request->data['id_list'])) {
            if (is_array($request->data['id_list'])) {
                $params['id_list'] = implode(',', $request->data['id_list']);
            } else {
                $params['id_list'] = $request->data['id_list'];
            }
        }
        if (!empty($request->data['id_cat'])) {
            if (is_array($request->data['id_cat'])) {
                $params['id_cat'] = implode(',', $request->data['id_cat']);
            } else {
                $params['id_cat'] = $request->data['id_cat'];
            }
        }
        if (!empty($request->data['id_item'])) {
            if (is_array($request->data['id_item'])) {
                $params['id_item'] = implode(',', $request->data['id_item']);
            } else {
                $params['id_item'] = $request->data['id_item'];
            }
        }
        if (!empty($request->data['id_sub'])) {
            if (is_array($request->data['id_sub'])) {
                $params['id_sub'] = implode(',', $request->data['id_sub']);
            } else {
                $params['id_sub'] = $request->data['id_sub'];
            }
        }
        if (!empty($request->data['id_brand'])) {
            $params['id_brand'] = $request->data['id_brand'];
        }
        if (!empty($request->id_parent)) {
            $params['id_parent'] = $request->id_parent;
        }

        $params['page'] = $request->page;

        if (!empty($request->{"button-out"})) {
            $params = array_diff_key($params, array_flip(['id'])); // Loại bỏ id
            return transfer(__('admin.capnhatdulieuthanhcong'), true, url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], $params));
        } else {
            return transfer(__('admin.capnhatdulieuthanhcong'), true, url('admin', ['com' => $com, 'act' => 'edit', 'type' => $type], $params));
        }
    }

    private function getDateFolder($path): string
    {
        $folder = date('Y/m/d');
        $storeDir   = rtrim($path, '/') . '/' . $folder;
        $fullDir = public_path($storeDir);
        $this->ensureDirectoryExists($fullDir);
        return $storeDir;
    }

    private function ensureDirectoryExists(string $dir): void
    {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        chmod($dir, 0755);
    }

    private function log(string $operation, $data=null, $model=null): void
    {
        $device = strtolower(agent()->deviceType());
        UserLogModel::create([
            'id_user' => Auth::guard('admin')->user()->id,
            'operation' => $operation,
            'data' => json_encode($data, JSON_UNESCAPED_UNICODE),
            'model' => $model,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'device' => $device,
        ]);
    }
}