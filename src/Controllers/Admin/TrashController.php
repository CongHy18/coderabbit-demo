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
use NASANICORE\Core\Support\Facades\Flash;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Models\LinkModel;
use NASANICORE\Traits\TraitSave;
use NASANICORE\Models\ProductModel;
use NASANICORE\Models\ProductListModel;
use NASANICORE\Models\ProductCatModel;
use NASANICORE\Models\ProductItemModel;
use NASANICORE\Models\ProductSubModel;
use NASANICORE\Models\ProductTagsModel;
use NASANICORE\Models\NewsModel;
use NASANICORE\Models\NewsListModel;
use NASANICORE\Models\NewsCatModel;
use NASANICORE\Models\NewsItemModel;
use NASANICORE\Models\NewsSubModel;
use NASANICORE\Models\NewsTagsModel;
use NASANICORE\Models\StaticPageModel;
use NASANICORE\Models\PhotoModel;
use NASANICORE\Models\OrderModel;
use NASANICORE\DatabaseCore\Eloquent\SoftDeletes;
use NASANICORE\DatabaseCore\LengthAwarePaginator;
use NASANICORE\DatabaseCore\Paginator;

class TrashController
{
    use TraitSave;
    private $configType;
    private $upload;
    private $table_delete;

    public function __construct()
    {
        $this->configType = json_decode(json_encode(config('type')))->trash;
        $this->table_delete = config('type.table_trash');
    }

    /* Sub */

    public function man($com, $act, $type, Request $request)
    {
        $keyword = (!empty($request->keyword)) ? htmlspecialchars($request->keyword) : '';
        $row_array = [];
        $perPage = 10;
        $page = request()->get('page', 1);
        $collection = collect($this->table_delete)
            ->flatMap(function ($model) {
                return $model::select('*')->onlyTrashed()
                    ->get()
                    ->map(function ($item) use ($model) {
                        $item->table = (new $model)->getTable();
                        return $item;
                    });
            })
            ->sortByDesc('deleted_at')
            ->values();
        $items = new LengthAwarePaginator(
            $collection->forPage($page, $perPage),
            $collection->count(),
            $perPage,
            $page,
            [
                'path'  => request()->url(),
                'query' => request()->query(),
            ]
        );
        return view('trash.man.man', ['items' => $items]);
    }

    public function restore($com, $act, $type, Request $request)
    {
        $itemsParam = $request->get('items');
        if (!empty($itemsParam)) {
            $pairs = array_filter(explode(',', $itemsParam));
            foreach ($pairs as $pair) {
                $pair = trim($pair);
                $tmp = explode('@', $pair, 2);
                $model = isset($tmp[0]) ? urldecode($tmp[0]) : null;
                $id    = isset($tmp[1]) ? (int) $tmp[1] : 0;
                if (
                    empty($model) || $id <= 0 ||
                    !class_exists($model) ||
                    !in_array($model, $this->table_delete, true)
                ) {
                    continue;
                }
                $row = $model::withTrashed()->find($id);
                if ($row && method_exists($row, 'trashed') && $row->trashed()) {
                    $row->restore();
                }
            }
            return response()->redirect(
                url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page])
            );
        }
        $model = $request->get('model') ?: $request->get('modal');
        $id = (int) $request->get('id', 0);
        if (
            !empty($model) && $id > 0 &&
            class_exists($model) &&
            in_array($model, $this->table_delete, true)
        ) {
            $row = $model::withTrashed()->find($id);
            if ($row && method_exists($row, 'trashed') && $row->trashed()) {
                $row->restore();
            }
        }
        return response()->redirect(
            url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page])
        );
    }

    public function delete($com, $act, $type, Request $request)
    {
        // Xoá 1
        if (!empty($request->id)) {
            // Model phải được gửi lên (khuyến nghị)
            $model = $request->get('model');
            // Validate model có nằm trong whitelist không
            if (empty($model) || !in_array($model, $this->table_delete, true)) {
                return transfer(__('admin.xoaddulieuthatbai'), true, linkReferer());
            }
            $id = (int) $request->id;
            $row = $model::withTrashed()->find($id);
            if (!empty($row)) {
                // Chỉ forceDelete nếu đang ở trạng thái trashed (an toàn)
                if (method_exists($row, 'trashed') && $row->trashed()) {
                    $row->forceDelete();
                }
            }
        }
        // Xoá nhiều
        elseif (!empty($request->items)) {
            $itemsParam = $request->get('items'); // string
            $pairs = array_filter(explode(',', $itemsParam));
            foreach ($pairs as $pair) {
                [$modelEnc, $id] = array_pad(explode('@', $pair, 2), 2, null);
                $model = urldecode($modelEnc);
                $id = (int)$id;
                if ($model && in_array($model, $this->table_delete, true)) {
                    $row = $model::withTrashed()->find($id);
                    if ($row && $row->trashed()) $row->forceDelete();
                }
            }
        }
        return response()->redirect(
            url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page])
        );
    }

}
