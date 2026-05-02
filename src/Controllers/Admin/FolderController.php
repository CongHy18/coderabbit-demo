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
use NASANICORE\Core\Support\Facades\Auth;
use NASANICORE\Core\Support\Facades\File;
use NASANICORE\Core\Support\Facades\Hash;
use NASANICORE\Core\Support\Facades\Validator;
use NASANICORE\Core\Support\JsonResponse;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Core\Support\Facades\Flash;
use NASANICORE\Traits\TraitSave;
use NASANIPermission\Models\Role;

class FolderController
{
    public function man($com, $act, $type, Request $request)
    {
        $baseDir  = base_path('upload');
        $realBase = realpath($baseDir);
        // if ($realBase === false || !is_dir($realBase)) {
        //     abort(500, 'Upload directory not found');
        // }
        // 1) Build folder-only tree
        $folderTree = $this->scanFolderTreeOnly($realBase, $realBase);
        if ($folderTree === null) {
            $folderTree = ['type'=>'dir','name'=>'upload','path'=>'/','children'=>[]];
        }
        // 2) Tìm "folder đầu tiên" để hiển thị lúc vào
        $firstFolderRel = $this->findFirstFolderRel($folderTree); // có thể là '/' nếu không có con
        // 3) Folder hiện tại lấy từ query (?path=...) hoặc mặc định folder đầu tiên
        $currentRel = (string) $request->query('path', $firstFolderRel);
        $currentRel = $this->normalizeRel($currentRel);
        // 4) Resolve current folder (chống ../)
        $currentReal = $this->resolveInsideBase($realBase, $currentRel);
        // 5) Lấy danh sách file trong folder hiện tại (KHÔNG đệ quy)
        $files = $this->listFilesInDir($currentReal, $realBase);
        return view('folder.man', [
            'baseDir'    => $realBase,
            'folderTree' => $folderTree,
            'filesMap'   => $this->mapFilesByFolder($realBase),
        ]);

    }

    private function findFirstFolderRel(array $tree): string
    {
        // Ưu tiên folder con đầu tiên; nếu không có thì root '/'
        if (!empty($tree['children'])) {
            return $tree['children'][0]['path'] ?? '/';
        }
        return '/';
    }

    private function listFilesInDir(string $dirReal, string $baseReal): array
    {
        $items = @scandir($dirReal);
        if ($items === false) return [];
        $files = [];
        foreach ($items as $name) {
            if ($name === '.' || $name === '..') continue;

            $full = $dirReal . DIRECTORY_SEPARATOR . $name;
            if (is_dir($full)) continue;

            $files[] = [
                'name' => $name,
                'path' => $this->relPath($full, $baseReal),
                'size' => @filesize($full) ?: 0,
                'mtime' => @filemtime($full) ?: 0,
            ];
        }
        usort($files, fn($a,$b) => strcasecmp($a['name'], $b['name']));
        return $files;
    }

    private function normalizeRel(string $rel): string
    {
        $rel = str_replace(["\0", '\\'], ['', '/'], $rel);
        $rel = preg_replace('#/+#', '/', $rel) ?? '';
        $rel = trim($rel);
        $rel = ltrim($rel, '/');
        return $rel === '' ? '/' : $rel;
    }

    private function resolveInsideBase(string $baseReal, string $rel): string
    {
        $target = $baseReal . ($rel !== '/' ? DIRECTORY_SEPARATOR . $rel : '');
        $realTarget = realpath($target);
        // if ($realTarget === false || !is_dir($realTarget)) {
        //     abort(404, 'Folder not found');
        // }
        // if (strpos($realTarget, $baseReal) !== 0) {
        //     abort(403, 'Access denied');
        // }
        return $realTarget;
    }

    private function relPath(string $fullPath, string $baseReal): string
    {
        $fullPath = str_replace('\\', '/', $fullPath);
        $baseReal  = str_replace('\\', '/', $baseReal);
        if (strpos($fullPath, $baseReal) === 0) {
            $rel = ltrim(substr($fullPath, strlen($baseReal)), '/');
            return $rel === '' ? '/' : $rel;
        }
        return $fullPath;
    }
    private function mapFilesByFolder(string $base): array
    {
        $result = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($base, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );
        foreach ($iterator as $item) {
            if ($item->isFile()) {
                $dir = str_replace($base, '', dirname($item->getPathname()));
                $dir = trim(str_replace('\\', '/', $dir), '/');
                $dir = $dir === '' ? '/' : $dir;

                $result[$dir][] = [
                    'name' => $item->getFilename(),
                    'size' => $item->getSize(),
                    'dir'  => $dir,
                ];
            }
        }
        return $result;
    }

    private function scanFolderTreeOnly(string $dirReal, string $baseReal): array
    {
        $node = [
            'type' => 'dir',
            'name' => basename($dirReal),
            'path' => $this->relPath($dirReal, $baseReal),
            'children' => [],          
            'subtree_files_count' => 0, 
        ];
        $items = @scandir($dirReal) ?: [];
        $isRoot = (realpath($dirReal) === realpath($baseReal));
        $directFiles = 0;
        foreach ($items as $name) {
            if ($name === '.' || $name === '..') continue;
            $full = $dirReal . DIRECTORY_SEPARATOR . $name;
            if (is_dir($full)) {
                if ($isRoot && strcasecmp($name, 'IP') === 0 || $isRoot && strcasecmp($name, 'framework') === 0) {
                    continue;
                }
                $real = realpath($full);
                if ($real === false) continue;
                if (strpos($real, $baseReal) !== 0) continue;

                $child = $this->scanFolderTreeOnly($real, $baseReal);
                $node['children'][] = $child;
            } else {
                // file trực tiếp (có thể bỏ qua file hệ thống)
                if (in_array($name, ['.DS_Store', 'Thumbs.db'], true)) continue;
                $directFiles++;
            }
        }
        usort($node['children'], fn($a,$b) => strcasecmp($a['name'], $b['name']));
        // subtree_files_count = file trực tiếp + tổng subtree_files_count của children
        $sum = $directFiles;
        foreach ($node['children'] as $child) {
            $sum += (int)($child['subtree_files_count'] ?? 0);
        }
        $node['subtree_files_count'] = $sum;
        return $node;
    }
}