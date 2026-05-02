<?php
/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */
namespace NASANICORE\Controllers;
use NASANICORE\Core\Support\Facades\File;
use NASANICORE\Core\Support\Facades\Image;
use NASANICORE\Models\PhotoModel;
use Illuminate\Support\Str;
use NASANICORE\Controllers\Controller;
use Intervention\Image\Colors\Rgb\Colorspace as RgbColorspace;
use Throwable;

class InterventionController
{
    protected $useWebp = false;
    protected $quality = 100;
    protected $ext = '';
    public function __construct()
    {
        $this->useWebp = config('app.useWebp');
        $this->ext = ($this->useWebp) ? '.webp' : '';
    }
    public function thumb($thumbsize, $path,$imageUrl)
    {
        $imageUrl = ($this->useWebp)
            ? Str::beforeLast($imageUrl, '.webp')
            : $imageUrl;

        [$width, $height, $zoom_crop] = array_pad(explode('x', $thumbsize), 3, null);
        $thumb_base = rtrim(thumb_path(), '/') . '/' . $thumbsize . '/' . trim($path, '/');
        $fullPath = $thumb_base . '/' . ltrim($imageUrl, '/') . $this->ext;
        $saveDir = pathinfo($fullPath, PATHINFO_DIRNAME);
        $this->ensureDirectoryExists($saveDir);
        $image = $this->getRead($thumb_base, $imageUrl, $width, $height, $zoom_crop, $path);
        $extImg    = pathinfo($imageUrl, PATHINFO_EXTENSION);
        $imageSave = $this->encode($extImg, $image);
        $imageSave->save($fullPath);
        return $this->response($extImg, $image);
    }
    public function watermark($thumbsize, $path, $imageUrl)
    {
       $imageUrl = ($this->useWebp)
            ? Str::beforeLast($imageUrl, '.webp')
            : $imageUrl;

        [$width, $height, $zoom_crop] = array_pad(explode('x', $thumbsize), 3, null);
        $thumb_base = rtrim(watermark_path(), '/') . '/' . $thumbsize . '/' . trim($path, '/');
        $fullPath = $thumb_base . '/' . ltrim($imageUrl, '/') . $this->ext;
        $saveDir = pathinfo($fullPath, PATHINFO_DIRNAME);
        $this->ensureDirectoryExists($saveDir);
        $image = $this->getRead($thumb_base, $imageUrl, $width, $height, $zoom_crop, $path);
        
        $watermark = remember('watermark_product', 3600, function () {
            return PhotoModel::where('type', 'watermark_product')->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])->first();
        });
        if (!empty($watermark)) {
            $options = (!empty($watermark['options'])) ? json_decode($watermark['options'], true) : ['position' => 'top-left', 'offset_x' => 0, 'offset_y' => 0, 'opacity' => 100];
            $wte = Image::read(upload_path() . '/' . $watermark->photo);
            $wte->contain(config('type.photo.watermark_product.width'), config('type.photo.watermark_product.height'), background: 'ffffff00', position: 'center');
            $image->place(
                $wte,
                $options['position'],
                $options['offset_x'],
                $options['offset_y'],
                $options['opacity'],
            );
        }
        $extImg = pathinfo($imageUrl, PATHINFO_EXTENSION);
        $imageSave = $this->encode($extImg, $image);
        $imageSave->save($fullPath);
        return $this->response($extImg, $image);
    }
    protected function encode($ext,$image)
    {
        return match($ext) {
            'jpg', 'jpeg' => $image->toJpeg($this->quality),
            'png' => $image->toPng(),
            'gif' => $image->toGif(),
            'webp' => $image->toWebp($this->quality),
            default => $image->toPng(),
        };
    }
    protected function response($extImg, $image)
    {
        $mediaType = $this->encode($extImg, $image)->mediaType();
        header('Content-Type:'. $mediaType);
        echo $this->encode($extImg, $image); exit;
    }
    /**
     * @param string $thumb_path
     * @param $folder
     * @param $imageUrl
     * @param $ext
     * @param mixed $width
     * @param mixed $height
     * @return mixed
     */
    public function getRead(
        string $thumb_path, 
        $imageUrl, 
        mixed $width, 
        mixed $height, 
        mixed $zoom_crop, 
        $path = ''
    ): mixed {
        if (!file_exists($thumb_path)) {
            mkdir($thumb_path, 0777, true);
        }
        $folder = ($path == 'assets')
            ? base_path('assets/')
            : upload_path();
        $fallbackPath = base_path('assets/images/noimage.png');
        $imagePath = $folder . '/' . $imageUrl;
        $useFallback = empty($imageUrl) || !is_file($imagePath) || filesize($imagePath) === 0;
        if ($useFallback) {
            $imagePath = $fallbackPath;
        }
        try {
            $image = Image::read($imagePath);
        } catch (Throwable $e) {
            if ($imagePath !== $fallbackPath) {
                $image = Image::read($fallbackPath);
            } else {
                throw $e;
            }
        }
        $image->setColorspace(RgbColorspace::class);

        if ($zoom_crop == 3) {
            $image->scale($width, $height);
        } elseif ($zoom_crop == 2) {
            $image->contain($width, $height, background: 'transparent', position: 'center');
        } else {
            $image->cover($width, $height, position: 'center');
        }
        return $image;
    }

    private function ensureDirectoryExists(string $dir): void
    {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }
}