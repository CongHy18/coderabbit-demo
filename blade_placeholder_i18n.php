<?php
/**
 * Convert Vietnamese text inside placeholder="..." to:
 *   placeholder="{{ __('admin.key') }}"
 *
 * Also generate / merge:
 *   Src/Lang/vn/admin.json
 *
 * Usage:
 *   php blade_placeholder_i18n.php Src/Views/admin
 */

if (PHP_SAPI !== 'cli') {
    exit("Run via CLI only.\n");
}

$viewsDir = $argv[1] ?? null;
if (!$viewsDir || !is_dir($viewsDir)) {
    exit("Usage: php blade_placeholder_i18n.php Src/Views/admin\n");
}
$viewsDir = rtrim($viewsDir, DIRECTORY_SEPARATOR);

$langPath = 'Src/Lang/vn/admin.json';

/* ================= LOAD LANG ================= */

$lang = loadLangJson($langPath);      // key => phrase
$phraseToKey = array_flip($lang);     // phrase => key
$newCollected = [];

/* ================= SCAN FILES ================= */

$rii = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($viewsDir, FilesystemIterator::SKIP_DOTS)
);

foreach ($rii as $file) {
    if (!$file->isFile()) continue;
    if (!preg_match('/\.blade\.php$/i', $file->getFilename())) continue;

    $path = $file->getPathname();
    $content = file_get_contents($path);
    if ($content === false) continue;

    $original = $content;

    // Protect script/style/comments
    $protected = [];
    $content = protectBlocks($content, $protected);

    $replInFile = 0;

    // ==== CONVERT PLACEHOLDER ====
    $content = preg_replace_callback(
        '/\bplaceholder\s*=\s*(["\'])(.*?)\1/u',
        function ($m) use (&$lang, &$phraseToKey, &$newCollected, &$replInFile) {
            $quote = $m[1];
            $text  = trim($m[2]);

            // Skip empty
            if ($text === '') return $m[0];

            // Skip if already i18n
            if (strpos($text, '__(') !== false || strpos($text, '{{') !== false) {
                return $m[0];
            }

            // Only Vietnamese
            if (!containsVietnamese($text)) return $m[0];

            // Determine key
            if (isset($phraseToKey[$text])) {
                $key = $phraseToKey[$text];
            } else {
                $baseKey = makeKey($text);
                $key = uniqueKey($baseKey, $lang, $newCollected);
                $phraseToKey[$text] = $key;
                $newCollected[$key] = $text;
            }

            $replInFile++;
            return 'placeholder="' . "{{ __('admin.$key') }}" . '"';
        },
        $content
    );

    // Restore protected blocks
    if ($protected) {
        $content = strtr($content, $protected);
    }

    if ($content !== $original) {
        file_put_contents($path, $content);
        echo "[UPDATED] $path (placeholders: $replInFile)\n";
    }
}

/* ================= WRITE LANG ================= */

$lang = array_merge($lang, $newCollected);
ksort($lang);
writeLangJson($langPath, $lang);

echo "\nDONE\n";
echo "New keys: " . count($newCollected) . "\n";
echo "Lang file: $langPath\n";

/* ================= HELPERS ================= */

function loadLangJson(string $path): array
{
    if (!is_file($path)) return [];
    $json = file_get_contents($path);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

function writeLangJson(string $path, array $data): void
{
    $dir = dirname($path);
    if (!is_dir($dir)) mkdir($dir, 0775, true);

    file_put_contents(
        $path,
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL
    );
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

function containsVietnamese(string $s): bool
{
    return (bool)preg_match('/[À-ỹĂăÂâĐđÊêÔôƠơƯưÁÉÍÓÚÝáéíóúýẠ-ỵ]/u', $s);
}

function makeKey(string $s): string
{
    $s = vnToAscii($s);
    $s = mb_strtolower($s, 'UTF-8');
    $s = preg_replace('/[^a-z0-9\s]/', '', $s);
    return str_replace(' ', '', trim($s));
}

function uniqueKey(string $base, array $old, array $new): string
{
    if (!isset($old[$base]) && !isset($new[$base])) return $base;
    $i = 2;
    while (isset($old[$base.$i]) || isset($new[$base.$i])) $i++;
    return $base.$i;
}

function vnToAscii(string $s): string
{
    $map = [
        'á'=>'a','à'=>'a','ả'=>'a','ã'=>'a','ạ'=>'a',
        'ă'=>'a','ắ'=>'a','ằ'=>'a','ẳ'=>'a','ẵ'=>'a','ặ'=>'a',
        'â'=>'a','ấ'=>'a','ầ'=>'a','ẩ'=>'a','ẫ'=>'a','ậ'=>'a',
        'đ'=>'d','Đ'=>'D',
        'é'=>'e','è'=>'e','ẻ'=>'e','ẽ'=>'e','ẹ'=>'e',
        'ê'=>'e','ế'=>'e','ề'=>'e','ể'=>'e','ễ'=>'e','ệ'=>'e',
        'í'=>'i','ì'=>'i','ỉ'=>'i','ĩ'=>'i','ị'=>'i',
        'ó'=>'o','ò'=>'o','ỏ'=>'o','õ'=>'o','ọ'=>'o',
        'ô'=>'o','ố'=>'o','ồ'=>'o','ổ'=>'o','ỗ'=>'o','ộ'=>'o',
        'ơ'=>'o','ớ'=>'o','ờ'=>'o','ở'=>'o','ỡ'=>'o','ợ'=>'o',
        'ú'=>'u','ù'=>'u','ủ'=>'u','ũ'=>'u','ụ'=>'u',
        'ư'=>'u','ứ'=>'u','ừ'=>'u','ử'=>'u','ữ'=>'u','ự'=>'u',
        'ý'=>'y','ỳ'=>'y','ỷ'=>'y','ỹ'=>'y','ỵ'=>'y',
    ];
    return strtr($s, $map);
}
