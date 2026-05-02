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
use NASANICORE\DatabaseCore\Eloquent\Casts\Attribute;
use DB;

trait TraitAttr
{
    public function getSeo($com = 'product', $act = 'man')
    {
        $currentModelClass = get_class($this);
        $currentTableName = (new $currentModelClass)->getTable();
        return $this->belongsTo('\NASANICORE\Models\SeoModel', 'id', 'id_parent')
            ->join($currentTableName, $currentTableName . '.id', '=', 'seo.id_parent')
            ->select('seo.*', $currentTableName . '.photo', $currentTableName . '.options as base_options')
            ->where('seo.type', $this->type)
            ->where('seo.act', $act)
            ->where('seo.com', $com);
    }
    public function getPhotos()
    {
        return $this->hasMany('\NASANICORE\Models\GalleryModel', 'id_parent', 'id')->where('type_parent', $this->type);
    }

    public function deleteSlug(): \NASANICORE\DatabaseCore\Eloquent\Relations\hasMany
    {
        return $this->hasMany('\NASANICORE\Models\SlugModel', 'id_parent');
    }

    public function scopedatePublish($query): \NASANICORE\DatabaseCore\Eloquent\Builder
    {
        return $query->where(function ($query) {
            $query->whereNull('date_publish')->orWhere('date_publish', '<', \Carbon\Carbon::now());
        });
    }

    protected function slug(): Attribute
    {
        return Attribute::get(fn() => url('slugweb', ['slug' => $this->{'slug' . (session()->get('locale') ?? 'vi')}]));
    }

    protected function img(): Attribute
    {
        return Attribute::get(fn() => new \NASANICORE\Helpers\ImageOptions(
            $this->imgConfig() ?? []
        ));
    }

    protected function imgConfig()
    {
        $table = $this->getTable();
        $base = config("type.{$table}.{$this->type}");
        if (isset($table)) {
            if (str_contains($table, '_list')) {
                return $base['categories']['list']['images'] ?? [];
            }

            if (str_contains($table, '_cat')) {
                return $base['categories']['cat']['images'] ?? [];
            }

            if (str_contains($table, '_item')) {
                return $base['categories']['item']['images'] ?? $base['categories']['cat']['images'] ?? [];
            }
        }
        if (isset($base['width']) && isset($base['height'])) {
            return $base;
        }
        return $base['images'] ?? [];
    }
}