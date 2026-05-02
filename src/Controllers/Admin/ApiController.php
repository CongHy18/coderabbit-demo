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
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Models\GalleryModel;
use NASANICORE\Core\Support\Facades\File;
use NASANICORE\Models\PropertiesListModel;
use NASANICORE\Models\ProductPropertiesModel;
use NASANICORE\Models\NewslettersModel;
use NASANICORE\Models\SlugModel;
use NASANICORE\Models\PhotoModel;
use NASANICORE\Models\LinkModel;
use NASANICORE\Traits\TraitSave;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use DB;

class ApiController
{
    use TraitSave;
    private $locale;
    public function __construct()
    {
        $this->locale = (count(config('app.slugs')) > 1) ? session()->get('locale-admin') ?? 'vi' : 'vi';
    }
    public function status(Request $request)
    {
        $table = (!empty($request->table)) ? htmlspecialchars($request->table) : '';
        $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
        $attr = (!empty($request->attr)) ? htmlspecialchars($request->attr) : '';
        if ($id) {
            $status_detail = DB::table($table)->select('status')->where('id', $id)->first();
            $status_array = (!empty($status_detail->status)) ? explode(',', $status_detail->status) : array();
            if (array_search($attr, $status_array) !== false) {
                $key = array_search($attr, $status_array);
                unset($status_array[$key]);
            } else {
                array_push($status_array, $attr);
            }
            DB::table($table)->where('id', $id)->update(['status' => implode(',', $status_array)]);
            deleteOldThumbnails('caches/@');
        }
    }

    public function loadstatus(Request $request)
    {
        $value = (!empty($request->value)) ? htmlspecialchars($request->value) : 0;
        $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
        DB::table('orders')->where('id', $id)->update(['order_status' => $value]);
    }

    public function quickview(Request $request)
    {
        $value = (!empty($request->value)) ? htmlspecialchars($request->value) : '';
        $table = (!empty($request->table)) ? htmlspecialchars($request->table) : '';
        $type = (!empty($request->type)) ? htmlspecialchars($request->type) : '';
        $discount = (!empty($request->discount)) ? htmlspecialchars($request->discount) : 0;
        $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;

        if ($type == 'regular_price' || $type == 'sale_price') {
            $value = (!empty($value)) ? str_replace(",", "", $value) : 0;
            $data[$type] = $value;
        } else {
            $data[$type] = $value;
        }
        if (!empty($discount)) {
            $data['discount'] = $discount;
        }
        DB::table($table)->where('id', $id)->update($data);
    }

    public function resetlink(Request $request)
    {
        $link = (!empty($request->link)) ? htmlspecialchars($request->link) : '';
        return Func::checkWebsiteStatus($link);
    }

    public function deletephoto(Request $request)
    {
        $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
        $key = (!empty($request->key)) ? htmlspecialchars($request->key) : '';
        $upload = (!empty($request->upload)) ? htmlspecialchars($request->upload) : '';
        $table = (!empty($request->table)) ? htmlspecialchars($request->table) : '';
        $table = str_replace('-', '_', $table);
        if (!empty($id) && !empty($table)) {
            $row = DB::table($table)->select('*')->where('id', $id)->first();
            $data[$key] = '';
            DB::table($table)->where('id', $id)->update($data);
        }
    }

    public function deleteimg(Request $request)
    {
        $baseUpload = realpath(base_path('upload'));
        if ($baseUpload === false) {
            return response()->json(['ok' => false, 'error' => 'Upload dir not found'], 500);
        }

        $trashBase = $baseUpload . DIRECTORY_SEPARATOR . 'trash';

        // Input an toàn
        $dir  = trim(str_replace(['..', '\\'], '', $request->input('dir', '')), '/');
        $name = basename($request->input('name', ''));

        if ($name === '') {
            return response()->json(['ok' => false, 'error' => 'Invalid filename'], 400);
        }

        // Đường dẫn file hiện tại
        $srcPath = $baseUpload
            . ($dir ? DIRECTORY_SEPARATOR . $dir : '')
            . DIRECTORY_SEPARATOR
            . $name;

        $realSrc = realpath($srcPath);

        // Validate file
        if (!$realSrc || strpos($realSrc, $baseUpload) !== 0 || !is_file($realSrc)) {
            return response()->json(['ok' => false, 'error' => __('admin.filekhongtontai')], 404);
        }

        // ===== TRƯỜNG HỢP 1: FILE ĐÃ Ở TRASH → XOÁ LUÔN =====
        if (strpos($realSrc, $trashBase) === 0) {
            if (!@unlink($realSrc)) {
                return response()->json(['ok' => false, 'error' => __('admin.khongxoaduocfile')], 500);
            }

            return response()->json([
                'ok' => true,
                'mode' => 'hard_delete',
                'message' => __('admin.daxoavinhvienfile'),
            ]);
        }

        // ===== TRƯỜNG HỢP 2: FILE CHƯA Ở TRASH → CHUYỂN VÀO TRASH =====

        // Giữ nguyên cấu trúc thư mục trong trash
        $destDir  = $trashBase . ($dir ? DIRECTORY_SEPARATOR . $dir : '');
        $destPath = $destDir . DIRECTORY_SEPARATOR . $name;

        // Tạo thư mục nếu chưa tồn tại
        if (!is_dir($destDir)) {
            if (!mkdir($destDir, 0755, true) && !is_dir($destDir)) {
                return response()->json(['ok' => false, 'error' => __('admin.khongtaoduocthumuctrash')], 500);
            }
        }

        // Nếu trùng tên trong trash → thêm timestamp
        if (file_exists($destPath)) {
            $info = pathinfo($name);
            $newName = $info['filename']
                . '-' . time()
                . (isset($info['extension']) ? '.' . $info['extension'] : '');
            $destPath = $destDir . DIRECTORY_SEPARATOR . $newName;
        }

        if (!@rename($realSrc, $destPath)) {
            return response()->json(['ok' => false, 'error' => __('admin.khongthechuyenfilevaotrash')], 500);
        }

        return response()->json([
            'ok' => true,
            'mode' => 'soft_delete',
            'message' => __('admin.dachuyenfilevaotrash'),
            'trash_path' => str_replace($baseUpload, 'upload', $destPath),
        ]);
    }

    public function restore(Request $request)
    {
        $baseUpload = realpath(base_path('upload'));
        if ($baseUpload === false) {
            return response()->json(['ok' => false, 'error' => 'Upload dir not found'], 500);
        }

        $trashBase = $baseUpload . DIRECTORY_SEPARATOR . 'trash';

        $dir  = trim(str_replace(['..', '\\'], '', $request->input('dir', '')), '/');
        $name = basename($request->input('name', ''));

        if ($name === '') {
            return response()->json(['ok' => false, 'error' => 'Invalid filename'], 400);
        }

        // ✅ Normalize: nếu dir bắt đầu bằng trash/ thì bỏ trash/
        if ($dir === 'trash') $dir = '';
        if (strpos($dir, 'trash/') === 0) {
            $dir = substr($dir, strlen('trash/'));
        }

        // File hiện tại trong trash
        $trashPath = $trashBase
            . ($dir ? DIRECTORY_SEPARATOR . $dir : '')
            . DIRECTORY_SEPARATOR
            . $name;

        $realTrash = realpath($trashPath);

        if (!$realTrash || strpos($realTrash, $trashBase) !== 0 || !is_file($realTrash)) {
            return response()->json(['ok' => false, 'error' => __('admin.filekhongtontaitrongtrash')], 404);
        }

        // Restore về upload (bỏ trash)
        $restoreDir  = $baseUpload . ($dir ? DIRECTORY_SEPARATOR . $dir : '');
        $restorePath = $restoreDir . DIRECTORY_SEPARATOR . $name;

        if (!is_dir($restoreDir)) {
            if (!mkdir($restoreDir, 0755, true) && !is_dir($restoreDir)) {
                return response()->json(['ok' => false, 'error' => __('admin.khongtaoduocthumucrestore')], 500);
            }
        }

        // Nếu trùng tên → thêm timestamp
        if (file_exists($restorePath)) {
            $info = pathinfo($name);
            $newName = $info['filename']
                . '-' . time()
                . (isset($info['extension']) ? '.' . $info['extension'] : '');
            $restorePath = $restoreDir . DIRECTORY_SEPARATOR . $newName;
        }

        if (!@rename($realTrash, $restorePath)) {
            return response()->json(['ok' => false, 'error' => __('admin.khongtherestorefile')], 500);
        }

        return response()->json([
            'ok' => true,
            'message' => __('admin.dakhoiphucfile'),
        ]);
    }

    public function checklink(Request $request)
    {
        LinkModel::where('id', '<>', 0)->delete();
        foreach (config('type.table') as $table) {
            $data = DB::table($table)->get()->map(function ($data) use ($table) {
                $data->table = $table;
                return $data;
            });
            $row_array[] = $data;
        }

        $combined =  collect($row_array);
        foreach ($combined->flatten() as $row) {
            foreach (config('type.link_content') as $key => $value) {
                foreach (config('app.langs') as $k => $v) {
                    if (isset($row->{$value . $k}) && !empty($row->{$value . $k})) {
                        $dataLink = array();
                        $links = Func::contentHtml($row->{$value . $k});
                        if (!empty($links)) {
                            foreach ($links as $link) {
                                $href = $link->getAttribute('href');
                                $text = $link->nodeValue;
                                if (empty($text)) {
                                    $text = $link->querySelector('img');
                                }
                                $dataLink['id_parent'] = $row->id;
                                $dataLink['type'] = 'url';
                                $dataLink['type_link'] = 'href';
                                $dataLink['type_parent'] = $row->type;
                                $dataLink['namevi'] = $row->namevi;
                                $dataLink['slugvi'] = $row->slugvi;
                                $dataLink['content'] = $text;
                                $dataLink['link'] = $href;
                                $dataLink['table'] = $row->table;
                                $dataLink['field'] = $value . $k;
                                LinkModel::create($dataLink);
                            }
                            // foreach ($links['img'] as $link) {
                            //     $src = $link->getAttribute('src');
                            //     $text = $link;

                            //     $dataLink['id_parent'] = $row->id;
                            //     $dataLink['type'] = 'url';
                            //     $dataLink['type_link'] = 'src';
                            //     $dataLink['type_parent'] = $row->type;
                            //     $dataLink['namevi'] = $row->namevi;
                            //     $dataLink['slugvi'] = $row->slugvi;
                            //     $dataLink['content'] = $text;
                            //     $dataLink['link'] = $src;
                            //     $dataLink['table'] = $row->table;
                            //     $dataLink['field'] = $value . $k;
                            //     LinkModel::create($dataLink);
                            // }
                        }
                        unset($dataLink);
                    }
                }
            }
        };
    }

    public function deleteFolder(Request $request)
    {
        $baseUpload = realpath(base_path('upload'));
        if ($baseUpload === false || !is_dir($baseUpload)) {
            return response()->json(['ok' => false, 'error' => 'Upload dir not found'], 500);
        }

        $dir = (string) $request->input('dir', '');
        $dir = str_replace(["\0", "\\", ".."], ['', '/', ''], $dir);
        $dir = preg_replace('#/+#', '/', $dir) ?? '';
        $dir = trim($dir, '/');

        // Không cho xóa root upload
        if ($dir === '') {
            return response()->json(['ok' => false, 'error' => __('admin.khongduocxoathumucgocupload')], 400);
        }

        // ✅ Chặn xoá một số folder root cấp 1
        $protectedLevel1 = ['file', 'files', 'filemanager', 'photo', 'ip', 'framework', 'news', 'product', 'user', 'temp', 'trash'];
        $firstSegment = explode('/', $dir, 2)[0];

        if (in_array($firstSegment, $protectedLevel1, true) && $dir === $firstSegment) {
            // chỉ chặn đúng cấp 1 (vd "news"), không chặn "news/2026/..."
            return response()->json([
                'ok' => false,
                'error' => __('admin.khongduocxoathumuchethong', ['name' => $firstSegment])
            ], 403);
        }

        $target = $baseUpload . DIRECTORY_SEPARATOR . $dir;
        $realTarget = realpath($target);

        if ($realTarget === false || !is_dir($realTarget)) {
            return response()->json(['ok' => false, 'error' => __('admin.folderkhongtontai')], 404);
        }

        if (strpos($realTarget, $baseUpload) !== 0) {
            return response()->json(['ok' => false, 'error' => 'Access denied'], 403);
        }

        if (!$this->rrmdir($realTarget)) {
            return response()->json(['ok' => false, 'error' => __('admin.khongthexoathumuc')], 500);
        }
        $this->log('Delete folder ' . $dir, '');
        return response()->json(['ok' => true]);
    }

    private function rrmdir(string $dir): bool
    {
        if (!is_dir($dir)) return false;

        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($it as $file) {
            /** @var \SplFileInfo $file */
            if ($file->isDir()) {
                if (!@rmdir($file->getPathname())) return false;
            } else {
                if (!@unlink($file->getPathname())) return false;
            }
        }

        return @rmdir($dir);
    }

    public function uploadFile(Request $request)
    {
        $baseUpload = realpath(base_path('upload'));
        if ($baseUpload === false || !is_dir($baseUpload)) {
            return response()->json(['ok' => false, 'error' => 'Upload dir not found'], 500);
        }

        // dir tương đối trong upload
        $dir = (string) $request->input('dir', '/');
        $dir = str_replace(["\0", "\\", ".."], ['', '/', ''], $dir);
        $dir = preg_replace('#/+#', '/', $dir) ?? '';
        $dir = trim($dir, '/');
        $dir = $dir === '' ? '/' : $dir;

        // chặn upload vào trash (khuyến nghị)
        if ($dir === 'trash' || strpos($dir, 'trash/') === 0) {
            return response()->json(['ok' => false, 'error' => __('admin.khongtheuploadvaotrash')], 400);
        }

        if (!$request->hasFile('file')) {
            return response()->json(['ok' => false, 'error' => __('admin.khongcofileupload')], 400);
        }

        $file = $request->file('file');
        if (!$file->isValid()) {
            return response()->json(['ok' => false, 'error' => __('admin.filekhonghople')], 400);
        }

        // Tạo thư mục đích
        $destDir = $baseUpload . ($dir !== '/' ? DIRECTORY_SEPARATOR . $dir : '');
        $destDirReal = realpath($destDir);

        // Nếu chưa tồn tại thì tạo
        if ($destDirReal === false) {
            if (!mkdir($destDir, 0755, true) && !is_dir($destDir)) {
                return response()->json(['ok' => false, 'error' => __('admin.khongtaoduocthumucdich')], 500);
            }
            $destDirReal = realpath($destDir);
        }

        // đảm bảo nằm trong upload
        if ($destDirReal === false || strpos($destDirReal, $baseUpload) !== 0) {
            return response()->json(['ok' => false, 'error' => 'Access denied'], 403);
        }

        // Tên file an toàn
        $origName = $file->getClientOriginalName();
        $origName = preg_replace('/[^\pL\pN\.\-\_\s]+/u', '', $origName) ?: ('file-' . time());
        $origName = trim($origName);

        // Tránh trùng tên
        $finalName = $origName;
        $fullPath = $destDirReal . DIRECTORY_SEPARATOR . $finalName;

        if (file_exists($fullPath)) {
            $pi = pathinfo($origName);
            $base = $pi['filename'] ?? 'file';
            $ext  = isset($pi['extension']) ? '.' . $pi['extension'] : '';
            $finalName = $base . '-' . time() . $ext;
            $fullPath = $destDirReal . DIRECTORY_SEPARATOR . $finalName;
        }

        // Move
        $file->move($destDirReal, $finalName);

        return response()->json([
            'ok'   => true,
            'dir'  => $dir,
            'name' => $finalName,
            'size' => @filesize($fullPath) ?: 0,
        ]);
    }

    public function createFolder(Request $request)
    {
        $baseUpload = realpath(base_path('upload'));
        if ($baseUpload === false || !is_dir($baseUpload)) {
            return response()->json(['ok' => false, 'error' => 'Upload dir not found'], 500);
        }

        $parent = (string) $request->input('parent', '');
        $parent = str_replace(["\0", "\\", ".."], ['', '/', ''], $parent);
        $parent = preg_replace('#/+#', '/', $parent) ?? '';
        $parent = trim($parent, '/');

        // chặn tạo trong trash
        if ($parent === 'trash' || strpos($parent, 'trash/') === 0) {
            return response()->json(['ok' => false, 'error' => __('admin.khongthetaothumuctrongtrash')], 400);
        }

        $name = trim((string) $request->input('name', ''));
        if ($name === '' || !preg_match('/^[a-zA-Z0-9_\- ]+$/', $name)) {
            return response()->json(['ok' => false, 'error' => __('admin.tenthumuckhonghople')], 400);
        }

        $parentPath = $baseUpload . ($parent ? DIRECTORY_SEPARATOR . $parent : '');
        $realParent = realpath($parentPath);

        if ($realParent === false || !is_dir($realParent)) {
            return response()->json(['ok' => false, 'error' => __('admin.thumucchakhongtontai')], 404);
        }

        if (strpos($realParent, $baseUpload) !== 0) {
            return response()->json(['ok' => false, 'error' => 'Access denied'], 403);
        }

        $newPath = $realParent . DIRECTORY_SEPARATOR . $name;

        if (file_exists($newPath)) {
            return response()->json(['ok' => false, 'error' => __('admin.thumucdatontai')], 409);
        }

        if (!mkdir($newPath, 0755, true)) {
            return response()->json(['ok' => false, 'error' => __('admin.khongtaoduocthumuc')], 500);
        }

        return response()->json([
            'ok'   => true,
            'name' => $name,
            'path' => ($parent ? $parent . '/' : '') . $name,
        ]);
    }

    public function unusedPhotos(Request $request)
    {
        $baseUpload = realpath(base_path('upload'));
        if ($baseUpload === false || !is_dir($baseUpload)) {
            return response()->json(['ok' => false, 'error' => 'Upload dir not found'], 500);
        }

        $dir = (string) $request->input('dir', '');
        $dir = str_replace(["\0", "\\", ".."], ['', '/', ''], $dir);
        $dir = preg_replace('#/+#', '/', $dir) ?? '';
        $dir = trim($dir, '/');

        if ($dir === '' || $dir === '/') {
            return response()->json(['ok' => false, 'error' => __('admin.vuilongchonthumuccon')], 400);
        }

        if ($dir === 'trash' || strpos($dir, 'trash/') === 0) {
            return response()->json(['ok' => false, 'error' => __('admin.khongapdungtrongtrash')], 400);
        }

        $root = explode('/', $dir, 2)[0];

        $map = (array) config('type.folder', []);

        $scanDirReal = realpath($baseUpload . DIRECTORY_SEPARATOR . $dir);
        if ($scanDirReal === false || !is_dir($scanDirReal) || strpos($scanDirReal, $baseUpload) !== 0) {
            return response()->json(['ok' => false, 'error' => __('admin.folderkhongtontai')], 404);
        }

        $imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        $all = [];

        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($scanDirReal, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($it as $file) {
            if (!$file->isFile()) continue;

            $name = $file->getFilename();
            if ($name === '.htaccess') continue;

            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($ext, $imageExts, true)) continue;

            $full = str_replace('\\', '/', $file->getPathname());
            $base = str_replace('\\', '/', $baseUpload);

            // rel tính từ upload/
            $rel = ltrim(substr($full, strlen($base)), '/'); // vd: news/2026/01/12/a.jpg
            if ($rel === '' || strpos($rel, '..') !== false) continue;

            $dirRel = str_replace('\\', '/', dirname($rel));
            $dirRel = ($dirRel === '.' ? '/' : trim($dirRel, '/'));

            // index theo filename (basename) theo đúng yêu cầu "không có tên trong DB"
            $all[$name] = [
                'name' => $name,
                'dir'  => $dirRel === '' ? '/' : $dirRel,
                'path' => $rel,
                'size' => (int) $file->getSize(),
            ];
        }

        if (!$all) {
            return response()->json(['ok' => true, 'count' => 0, 'files' => []]);
        }

        $used = [];

        foreach ($map as $suffix) {

            $pick = [];

            // field đa ngôn ngữ: contentvi, contenten, descvi, descen
            foreach (config('app.langs', []) as $k => $v) {
                // nếu langs = ['vi'=>'...', 'en'=>'...'] hoặc ['vi','en']
                $lang = is_string($k) ? $k : $v;

                foreach (['content', 'desc'] as $field) {
                    $pick[] = $field . $lang;
                }
            }

            // field dùng chung
            $pick = array_merge($pick, ['photo', 'icon']);

            // loại trùng (phòng hờ)
            $pick = array_values(array_unique($pick));

            if (!$pick) continue;

            // lấy dữ liệu (nếu bảng lớn, nên paginate/limit theo nhu cầu)
            $rows = DB::table($suffix)->select('*')->get();

            foreach ($rows as $row) {
                foreach ($pick as $c) {
                    $val = $row->$c ?? null;
                    if (!is_string($val) || $val === '') continue;

                    // trích filename ảnh trong chuỗi: bắt các tên *.jpg|png|...
                    if (preg_match_all('/([a-zA-Z0-9_\-\.]+\.(?:jpg|jpeg|png|gif|webp|bmp|svg|doc|docx|pdf|rar|zip|ppt|pptx|xls|xlsx|mp3|mp4))/i', $val, $m)) {
                        foreach ($m[1] as $fn) {
                            $used[basename($fn)] = true;
                        }
                    } else {
                        // trường hợp val chỉ là "abc.jpg" hoặc "news/..../abc.jpg"
                        $b = basename($val);
                        if (preg_match('/\.(jpg|jpeg|png|gif|webp|bmp|svg|doc|docx|pdf|rar|zip|ppt|pptx|xls|xlsx|mp3|mp4)$/i', $b)) {
                            $used[$b] = true;
                        }
                    }
                }
            }
        }

        // 3) So sánh
        $unused = [];
        foreach ($all as $name => $info) {
            if (!isset($used[$name])) {
                $unused[] = $info;
            }
        }

        // sort cho đẹp
        usort($unused, fn($a, $b) => strcasecmp($a['name'], $b['name']));

        return response()->json([
            'ok' => true,
            'folder' => $dir,
            'root' => $root,
            'tables' => $map,
            'count' => count($unused),
            'files' => $unused,
        ]);
    }

    public function readmail(Request $request)
    {
        $check = (!empty($request->check)) ? htmlspecialchars($request->check) : '';
        $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;

        if (!empty($id)) {
            if (!empty($check)) {
                $data['confirm_status'] = 1;
            } else {
                $data['confirm_status'] = 2;
            }
            NewslettersModel::where('id', $id)->update($data);

            $row = NewslettersModel::select('id')
                ->where('confirm_status', 1)
                ->count();
        }
        echo $row;
    }

    public function slug(Request $request)
    {
        $dataSlug = array();
        $dataSlug['slug'] = (!empty($request->slug)) ? trim(htmlspecialchars($request->slug)) : '';
        $dataSlug['id'] = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
        $dataSlug['copy'] = (!empty($request->copy)) ? htmlspecialchars($request->copy) : 0;
        echo (Func::checkSlug($dataSlug) == 'exist') ? 0 : 1;
    }
    public function copy(Request $request)
    {
        $table = trim($request->table);
        $id    = (int) $request->id;
        $com   = isset($request->com) ? trim($request->com) : '';
        $type  = isset($request->type) ? trim($request->type) : '';


        $source = DB::table($table)->where('id', $id)->first();

        $source = (array) $source;
        $now = Carbon::now();

        $dataCopy = [
            'created_at' => $now,
            'updated_at' => $now,
        ];

        // 3) Copy theo đa ngôn ngữ
        foreach (config('app.langs') as $k => $v) {
            $nameKey = 'name' . $k;
            $slugKey = 'slug' . $k;
            $descKey = 'desc' . $k;
            $contentKey = 'content' . $k;

            if (array_key_exists($nameKey, $source) && $source[$nameKey] !== null) {
                // set tạm để insert được; sẽ update lại bằng suffix = newId ngay sau đó
                $dataCopy[$nameKey] = $source[$nameKey] . '-copy';
            }

            if (array_key_exists($slugKey, $source) && $source[$slugKey] !== null) {
                $dataCopy[$slugKey] = $source[$slugKey] . '-copy';
            }

            if (!empty($source[$descKey] ?? null)) {
                $dataCopy[$descKey] = $source[$descKey];
            }

            if (!empty($source[$contentKey] ?? null)) {
                $dataCopy[$contentKey] = $source[$contentKey];
            }
        }

        // 4) Copy các field tùy chọn (giữ logic cũ: chỉ set khi không rỗng)
        $optionalFields = [
            'id_list',
            'id_cat',
            'id_item',
            'id_sub',
            'photo',
            'code',
            'status',
            'link',
            'options2',
            'regular_price',
            'sale_price',
            'discount',
            'type',
            'numb',
        ];

        foreach ($optionalFields as $field) {
            if ($field === 'numb') {
                $dataCopy['numb'] = isset($source['numb']) ? ((int)$source['numb'] + 1) : 1;
            } else {
                if (!empty($source[$field] ?? null)) {
                    $dataCopy[$field] = $source[$field];
                }
            }
        }

        // Nếu bắt buộc phải giữ type/numb kể cả khi rỗng:
        // $dataCopy['type'] = $source['type'] ?? $type;
        // $dataCopy['numb'] = $source['numb'] ?? 0;

        // 5) Insert và lấy ID mới
        $newId = DB::table($table)->insertGetId($dataCopy);

        // 6) Update lại name/slug theo ID mới (tránh lỗi precedence và tránh dùng max(id)+1)
        $update = [];
        $dataSlug = [];

        foreach (config('app.langs') as $k => $v) {
            $nameKey = 'name' . $k;
            $slugKey = 'slug' . $k;

            if (array_key_exists($nameKey, $source) && $source[$nameKey] !== null) {
                $update[$nameKey] = $source[$nameKey] . '-' . $newId;
            }
            if (array_key_exists($slugKey, $source) && $source[$slugKey] !== null) {
                $update[$slugKey] = $source[$slugKey] . '-' . $newId;
                $dataSlug[$slugKey] = $update[$slugKey];
            }
        }

        if (!empty($update)) {
            DB::table($table)->where('id', $newId)->update($update);
        }

        // 7) Lấy controller từ slug bản gốc (nếu có) và insert slug cho bản copy
        $slugController = optional(
            SlugModel::select('controller')
                ->where('type', $type)
                ->where('id_parent', $id)
                ->orderByDesc('id')
                ->first()
        )->controller;

        $this->insertSlug($com, 'save', $type, $newId, $dataSlug, $slugController);

        return response()->json([
            'status' => true,
            'id'     => $newId,
        ]);
    }

    public function filer(Request $request)
    {
        $cmd = (!empty($request->cmd)) ? trim(htmlspecialchars($request->cmd)) : '';
        $id = (!empty($request->id)) ? trim(htmlspecialchars($request->id)) : 0;
        $com = (!empty($request->com)) ? trim(htmlspecialchars($request->com)) : '';
        $type = (!empty($request->type)) ? trim(htmlspecialchars($request->type)) : '';
        $id_parent = (!empty($request->id_parent)) ? trim(htmlspecialchars($request->id_parent)) : 0;
        $folder = (!empty($request->folder)) ? trim(htmlspecialchars($request->folder)) : '';
        $info = (!empty($request->info)) ? trim(htmlspecialchars($request->info)) : '';
        $value = (!empty($request->value)) ? trim(htmlspecialchars($request->value)) : '';
        $listid = (!empty($request->listid)) ? $request->listid : array();

        if ($cmd == 'delete' && $id > 0) {
            $row = GalleryModel::select('photo')->where('id', $id)->first();
            GalleryModel::where('id', $id)->delete();
        } else if ($cmd == 'edit' && $id > 0) {
            $gallery = array();
            $gallery[$info] = $value;
            GalleryModel::where('id', $id)->update($gallery);
        } else if ($cmd == 'delete-all' && $listid != '') {

            $listid = explode(",", $listid);

            for ($i = 0; $i < count($listid); $i++) {
                $row = GalleryModel::select('id', 'photo')->where('id', $listid[$i])->first();
                if (!empty($row)) {
                    GalleryModel::where('id', $row['id'])->delete();
                }
            }
        } else if ($cmd == 'updateNumb') {
            if ($id_parent) {
                $row = GalleryModel::select('id', 'numb')
                    ->where('id_parent', $id_parent)
                    ->where('com', $com)
                    ->where('type', $type)
                    ->where('type_parent', $type)
                    ->orderBy('numb', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();
            }

            if ($listid) {
                for ($i = 0; $i < count($listid); $i++) {
                    $arrId[] = $listid[$i];
                    $arrNumb[] = $row[$i]['numb'];
                    $data['numb'] = $row[$i]['numb'];
                    GalleryModel::where('id', $listid[$i])->update($data);
                }
                $data = array('id' => $arrId, 'numb' => $arrNumb);
                echo json_encode($data);
            }
        }
    }

    public function category(Request $request)
    {
        if (!empty($request->id)) {
            $level = (!empty($request->level)) ? htmlspecialchars($request->level) : 0;
            $table = (!empty($request->table)) ? htmlspecialchars($request->table) : '';
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $type = (!empty($request->type)) ? htmlspecialchars($request->type) : '';
            $row = null;

            switch ($level) {
                case '0':
                    if ($table == 'district') {
                        $id_temp = "id_city";
                    } else {
                        $id_temp = "id_list";
                    }
                    break;

                case '1':
                    $id_temp = "id_cat";
                    break;

                case '2':
                    $id_temp = "id_item";
                    break;

                default:
                    echo 'error ajax';
                    exit();
                    break;
            }

            $row = DB::table($table)->select('namevi', 'id')
                ->where([$id_temp => $id, 'type' => $type])
                ->get();

            $str = '<option value="0">' . __('admin.chondanhmuc') . '</option>';
            if (!empty($row)) {
                foreach ((array)json_decode($row, true) as $v) {
                    $str .= '<option value=' . $v["id"] . '>' . $v["namevi"] . '</option>';
                }
            }
        } else {
            $str = '<option value="0">' . __('admin.chondanhmuc') . '</option>';
        }

        echo $str;
    }

    public function categoryGroup(Request $request)
    {
        if (!empty($request->id)) {
            $level = (!empty($request->level)) ? htmlspecialchars($request->level) : 0;
            $table = (!empty($request->table)) ? htmlspecialchars($request->table) : '';
            $id = (!empty($request->id)) ? $request->id : array();

            $type = (!empty($request->type)) ? htmlspecialchars($request->type) : '';
            $row = null;

            switch ($level) {
                case '0':
                    $id_temp = "id_list";
                    $tableParent = 'product_list';
                    break;

                case '1':
                    $id_temp = "id_cat";
                    $tableParent = 'product_cat';
                    break;

                case '2':
                    $id_temp = "id_item";
                    $tableParent = 'product_item';
                    break;

                default:
                    echo 'error ajax';
                    exit();
                    break;
            }

            $row = DB::table($tableParent)->select('namevi', 'id')
                ->whereIN('id', $id)
                ->get()->map(function ($v, $k) use ($table, $id_temp) {
                    $v->cats = DB::table($table)->select('namevi', 'id')->where($id_temp, $v->id)->get();
                    return $v;
                });

            $str = '';

            if (!empty($row)) {
                $row = (array)json_decode($row, true);
                foreach ($row as $v) {
                    if (!empty($v['cats'])) {
                        $str .= '<optgroup label="' . $v['namevi'] . '">';
                        foreach ($v['cats'] as $value) {
                            $str .= '<option value=' . $value["id"] . '>' . $value["namevi"] . '</option>';
                        }
                        $str .= '</optgroup>';
                    }
                }
            }
        } else {
            $str = '<option value="0">' . __('admin.chondanhmuc') . '</option>';
        }

        echo $str;
    }

    public function database(Request $request)
    {
        $action = (!empty($request->action)) ? htmlspecialchars($request->action) : '';
        $result = array();
        $tables = array();
        if ($action) {
            $tables = DB::select('SHOW TABLES');
            if (!empty($tables)) {
                $result = Func::databaseMaintenance($action, $tables);
            }
        }
        echo json_encode($result);
    }

    public function numb(Request $request)
    {
        $table = (!empty($request->table)) ? htmlspecialchars($request->table) : '';
        $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
        $value = (!empty($request->value)) ? htmlspecialchars($request->value) : '';
        if ($id) {
            $data['numb'] = $value;
            DB::table($table)->where('id', $id)->update($data);
        }
    }

    public function place(Request $request)
    {
        if (!empty($request->id)) {
            $table = (!empty($request->table)) ? htmlspecialchars($request->table) : '';
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $row = null;
            $getWards = \NASANICORE\Models\Place\CityModel::find($id)->getWards()->get();
            $str = '<option value="0">' . __('admin.chondanhmuc') . '</option>';
            if (!empty($getWards)) {
                foreach ($getWards as $v) {
                    $str .= '<option value=' . $v["id"] . '>' . $v["name"] . '</option>';
                }
            }
        } else {
            $str = '<option value="0">' . __('admin.chondanhmuc') . '</option>';
        }
        echo $str;
    }

    public function propertiesList(Request $request)
    {
        $id = (!empty($request->id)) ? $request->id : 0;
        $propertieslist = PropertiesListModel::select('id', 'namevi')
            ->where('type', 'san-pham')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->whereRaw("FIND_IN_SET(?,id_list)", $id)
            ->get();
        view('component.propertiesList', ['propertieslist' => $propertieslist]);
    }

    public function properties(Request $request)
    {
        $lang = session()->get('locale-admin') ?? 'vi';
        $arrays = (!empty($request->properties)) ? $request->properties : '';
        if (!empty($arrays)) {
            foreach ($arrays as $key => $value) {
                if (empty(Func::checkCart($key))) {
                    unset($arrays[$key]);
                }
            }
        }
        $id_product = (!empty($request->id)) ? $request->id : 0;
        $data = (!empty($request->data)) ? $request->data : '';
        $regular_price = 0;
        $sale_price = 0;
        $number = 0;
        $status = '';
        if (!empty($arrays)) {
            $combined_array = array();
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

        if (!empty($combined_array)) {
            foreach ($combined_array as $key => $v) {
                $namevi = Func::nameProper($v, $lang);
                $id_properties = implode(',', $v);
                $code = md5($id_properties);
                if (!empty($id_product)) {
                    $price = ProductPropertiesModel::select('id', 'regular_price', 'sale_price', 'number', 'status')
                        ->where('id_parent', $id_product)
                        ->where('id_properties', $id_properties)
                        ->where('name' . $lang, $namevi)
                        ->first();
                }
                if (!empty($price)) {
                    $regular_price = $price['regular_price'];
                    $sale_price = $price['sale_price'];
                    $number = $price['number'];
                    $status = $price['status'];
                } else {
                    $regular_price = $data['regular_price'] ?? 0;
                    $sale_price = $data['sale_price'] ?? 0;
                    $number = 0;
                    $status = '';
                }
                $propertiescard['id_properties'] = $id_properties;
                $propertiescard['namevi'] = $namevi;
                $propertiescard['regular_price'] = $regular_price;
                $propertiescard['sale_price'] = $sale_price;
                $propertiescard['number'] = $number;
                $propertiescard['status'] = $status;
                view('component.propertiesCard', ['value' => $propertiescard, 'key' => $key, 'code' => $code]);
            }
        }
    }

    public function deleteFile(\Illuminate\Http\Request $request)
    {
        $baseUpload = realpath(base_path('upload'));

        if ($baseUpload === false) {
            return response()->json([
                'ok' => false,
                'error' => 'Upload directory not found'
            ], 500);
        }

        // ===== INPUT =====
        $dir  = trim(str_replace(['..', '\\'], '', (string)$request->input('dir', '')), '/');
        $name = basename((string)$request->input('name', ''));

        if ($name === '') {
            return response()->json([
                'ok' => false,
                'error' => 'Invalid filename'
            ]);
        }

        // ===== PATH FILE =====
        $filePath = $baseUpload
            . ($dir ? DIRECTORY_SEPARATOR . $dir : '')
            . DIRECTORY_SEPARATOR . $name;

        if (!file_exists($filePath) || !is_file($filePath)) {
            return response()->json([
                'ok' => false,
                'error' => 'File không tồn tại'
            ]);
        }

        // ===== TRASH PATH =====
        $trashDir  = $baseUpload . DIRECTORY_SEPARATOR . 'trash' . DIRECTORY_SEPARATOR . $dir;
        $trashFile = $trashDir . DIRECTORY_SEPARATOR . $name;

        // ===== FILE ĐÃ Ở TRASH =====
        if ($dir === 'trash' || strpos($dir, 'trash/') === 0) {

            if (@unlink($filePath)) {
                return response()->json([
                    'ok' => true,
                    'mode' => 'delete'
                ]);
            }

            return response()->json([
                'ok' => false,
                'error' => 'Không xoá được file'
            ]);
        }

        // ===== MOVE FILE VÀO TRASH =====
        if (!is_dir($trashDir)) {
            mkdir($trashDir, 0755, true);
        }

        // tránh trùng tên
        if (file_exists($trashFile)) {
            $info = pathinfo($name);
            $trashFile = $trashDir . DIRECTORY_SEPARATOR .
                $info['filename'] . '-' . time() . '.' . $info['extension'];
        }

        if (!rename($filePath, $trashFile)) {
            return response()->json([
                'ok' => false,
                'error' => 'Không thể chuyển file vào trash'
            ]);
        }

        return response()->json([
            'ok' => true,
            'mode' => 'trash'
        ]);
    }
}
