<?php

/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */
if (!function_exists('auth')) {
    function auth()
    {
        return \Auth::guard('member')->user();
    }
}
if (!function_exists('transfer')) {
    function transfer($showtext = '', $numb = '', $page_transfer = '')
    {
        return view('component.transfer', ['showtext' => $showtext, 'numb' => $numb, 'page_transfer' => $page_transfer]);
    }
}
if (!function_exists('json')) {
    function json($data, $status = 200)
    {
        (new \Illuminate\Http\JsonResponse($data, $status))->send();
        exit;
    }
}
if (!function_exists('vite')) {
    /**
     * Get a route by name
     * @param string|array $route The route to get
     * @param string|null $baseDir The base directory to look for the file(s)
     */
    function vite($files, $baseDir = null)
    {
        $baseDir = $baseDir ?? trim(app()->config['views']['view_templates'] ?? 'app/views', '/');

        if (is_array($files)) {
            $files = array_map(function ($file) use ($baseDir) {
                if (!empty($baseDir) && strpos($file, $baseDir) !== false) {
                    return $file;
                }

                return trim($baseDir, '/') . '/' . ltrim($file, '/');
            }, $files);
        } else if (is_string($files)) {
            if (strpos($files, $baseDir) === false) {
                $files = trim($baseDir, '/') . '/' . ltrim($files, '/');
            }

            $files = [$files];
        }

        return \NASANICORE\Helpers\Vite::build($files);
    }
}

if (!function_exists('linkReferer')) {
    function linkReferer(): array|string|null
    {
        if (!empty(request()->server('HTTP_REFERER'))) {
            return urldecode(request()->server('HTTP_REFERER'));
        } else {
            return '';
        }
    }
}

if (!function_exists('alert')) {
    function alert($notify = ''): void
    {
        echo '<script language="javascript">alert("' . $notify . '")</script>';
    }
}
if (! function_exists('minify_html')) {
    function minify_html($html): array|string|null
    {
        $search = array(
            '/\>[^\S ]+/s',
            '/[^\S ]+\</s',
            '/(\s)+/s'
        );
        $replace = array(
            '>',
            '<',
            '\\1'
        );
        return preg_replace($search, $replace, $html);
    }
}
if (! function_exists('convertToModelClass')) {
    function convertToModelClass($input)
    {
        $camelCase = str_replace(' ', '', ucwords(str_replace('-', ' ', $input)));
        $modelClass = $camelCase . 'Model';
        $namespace = '\\NASANICORE\\Models\\' . $modelClass;
        return $namespace;
    }
}

if (! function_exists('remember')) {
    function remember(string $cacheKey, int $timeCache, callable $callback, \Psr\Cache\CacheItemPoolInterface $cachePool = null)
    {
        $cachePool = new \Symfony\Component\Cache\Adapter\FilesystemAdapter('', 0, ROOT_PATH . '/caches');
        try {
            $cacheItem = $cachePool->getItem($cacheKey);
            if (!$cacheItem->isHit() || config('app.environment') == 'dev') {
                $data = $callback();
                $cacheItem->set($data);
                $cacheItem->expiresAfter($timeCache);
                $cachePool->save($cacheItem);
                return $data;
            } else {
                return $cacheItem->get();
            }
        } catch (\Psr\Cache\InvalidArgumentException $e) {
            throw $e;
        }
    }
}