<?php
/**
 * Rollback Blade i18n replacements using Src/Lang/vn/admin.json
 *
 * Usage:
 *   php blade_admin_rollback.php Src/Views/admin
 *
 * It will:
 * - Read Src/Lang/vn/admin.json (key => Vietnamese phrase)
 * - Replace {{ __('admin.key') }} and {!! __('admin.key') !!} back to phrase
 * - Replace __('admin.key') occurrences back to phrase (outside protected blocks)
 * - Skip <script>, <style>, <!-- -->, {{-- --}} blocks (protected)
 */

if (PHP_SAPI !== 'cli') {
    exit("Run via CLI only.\n");
}

$viewsDir = $argv[1] ?? null;
if (!$viewsDir || !is_dir($viewsDir)) {
    exit("Usage: php blade_admin_rollback.php Src/Views/admin\n");
}

$viewsDir = rtrim($viewsDir, DIRECTORY_SEPARATOR);
$langPath = 'Src/Lang/vn/admin.json';

if (!is_file($langPath)) {
    exit("Lang file not found: $langPath\n");
}

$map = loadLangJson($langPath);
if (!$map) {
    exit("Lang map is empty or invalid JSON: $langPath\n");
}

// Build lookup: "admin.key" => phrase
$fullKeyToPhrase = [];
foreach ($map as $k => $v) {
    if (is_string($k) && is_string($v) && $k !== '' && $v !== '') {
        $fullKeyToPhrase["admin.$k"] = $v;
    }
}

$rii = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($viewsDir, FilesystemIterator::SKIP_DOTS)
);

$changedFiles = 0;
$totalReplacements = 0;

foreach ($rii as $file) {
    if (!$file->isFile()) continue;
    if (!str_ends_with($file->getFilename(), '.blade.php')) continue;

    $path = $file->getPathname();
    $content = file_get_contents($path);
    if ($content === false) continue;

    $original = $content;

    // Protect blocks we must never touch
    $protected = [];
    $content = protectBlocks($content, $protected);

    $replInFile = 0;

    /**
     * 1) Rollback Blade echo wrappers:
     *    {{ __('admin.key') }}  -> phrase
     *    {!! __('admin.key') !!} -> phrase
     */
    $content = preg_replace_callback(
        '/\{\{\s*__\(\s*[\'"]([^\'"]+)[\'"]\s*\)\s*\}\}|\{\!\!\s*__\(\s*[\'"]([^\'"]+)[\'"]\s*\)\s*\!\!\}/u',
        function ($m) use (&$replInFile, $fullKeyToPhrase) {
            $k = $m[1] ?: ($m[2] ?? '');
            if ($k === '') return $m[0];

            if (isset($fullKeyToPhrase[$k])) {
                $replInFile++;
                return $fullKeyToPhrase[$k];
            }
            return $m[0];
        },
        $content
    );

    /**
     * 2) Rollback plain __('admin.key') usage (careful):
     *    __('admin.key') -> phrase
     */
    $content = preg_replace_callback(
        '/__\(\s*[\'"]([^\'"]+)[\'"]\s*\)/u',
        function ($m) use (&$replInFile, $fullKeyToPhrase) {
            $k = $m[1] ?? '';
            if ($k === '') return $m[0];

            if (isset($fullKeyToPhrase[$k])) {
                $replInFile++;
                return $fullKeyToPhrase[$k];
            }
            return $m[0];
        },
        $content
    );

    // Restore protected blocks
    if ($protected) {
        $content = strtr($content, $protected);
    }

    if ($content !== $original) {
        file_put_contents($path, $content);
        $changedFiles++;
        $totalReplacements += $replInFile;
        echo "[ROLLED BACK] $path (replacements: $replInFile)\n";
    }
}

echo "\nDONE\nChanged files: $changedFiles\nTotal replacements: $totalReplacements\n";


// ----------------- Helpers -----------------

function loadLangJson(string $path): array
{
    $json = file_get_contents($path);
    if ($json === false) return [];
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

function protectBlocks(string $c, array &$p): string
{
    $patterns = [
        '/<(script|style)\b[^>]*>.*?<\/\1>/is',
        '/<!--.*?-->/s',
        '/\{\-\-.*?\-\-\}/s',
    ];

    foreach ($patterns as $pt) {
        $c = preg_replace_callback($pt, function ($m) use (&$p) {
            $k = '__PROTECTED_' . count($p) . '__';
            $p[$k] = $m[0];
            return $k;
        }, $c);
    }
    return $c;
}

// PHP 7/8 polyfills
if (!function_exists('str_ends_with')) {
    function str_ends_with($h, $n) {
        if ($n === '') return true;
        return substr($h, -strlen($n)) === $n;
    }
}
