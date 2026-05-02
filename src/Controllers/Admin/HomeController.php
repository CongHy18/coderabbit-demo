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
use NASANICORE\Models\CounterModel;
use NASANICORE\Models\UserLogModel;
use NASANICORE\Models\OrdersModel;
use Carbon\Carbon;
use DB;

class HomeController
{
    private $table_delete;
    public function __construct()
    {
        $this->table_delete = config('type.table_trash');
    }
    public function index(Request $request)
    {
        if ((isset($request->month) && $request->month != '') && (isset($request->year) && $request->year != '')) {
            $time = $request->year . '-' . $request->month . '-1';
            $date = strtotime($time);
        } else {
            $date = strtotime(date('y-m-d'));
        }
        $day = date('d', $date);
        $month = date('m', $date);
        $year = date('Y', $date);
        $startOfMonth = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
        $daysInMonth = \Carbon\Carbon::create($year, $month, 1)->daysInMonth;
        $charts = array();
        $charts['month'] = $month;
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $startDate = \Carbon\Carbon::create($year, $month, $i)->startOfDay()->timestamp;
            $endDate = \Carbon\Carbon::create($year, $month, $i)->endOfDay()->timestamp;
            $todayrc = CounterModel::selectRaw('count(*) as todayrecord')
                ->whereBetween('tm', [$startDate, $endDate])
                ->first();
            $today_visitors = $todayrc['todayrecord'];
            $charts['series'][] = $today_visitors;
            $charts['labels'][] = 'D' . $i;
        }

        $data = CounterModel::select(
                DB::raw("COUNT(CASE WHEN browser <> '' THEN 1 END) as countBrowser"),
                DB::raw("COUNT(CASE WHEN device <> '' AND device <> 'robot' THEN 1 END) as countDevice")
            )
                ->addSelect([
                    'browser_data' => CounterModel::selectRaw("JSON_ARRAYAGG(JSON_OBJECT('browser', browser, 'count', total))")
                        ->fromSub(
                            CounterModel::select('browser', DB::raw('COUNT(*) as total'))
                                ->where('browser', '<>', '')
                                ->groupBy('browser'),
                            'browser_subquery'
                        ),

                    'device_data' => CounterModel::selectRaw("JSON_ARRAYAGG(JSON_OBJECT('device', device, 'count', total))")
                        ->fromSub(
                            CounterModel::select('device', DB::raw('COUNT(*) as total'))
                                ->where('device', '<>', '')
                                ->where('device', '<>', 'robot')
                                ->groupBy('device'),
                            'device_subquery'
                        ),

                    'topIP' => CounterModel::selectRaw("JSON_ARRAYAGG(JSON_OBJECT('ip', ip, 'visits', total))")
                        ->fromSub(
                            CounterModel::select('ip', DB::raw('COUNT(*) as total'))
                                ->groupBy('ip')
                                ->orderBy('total', 'desc')
                                ->limit(5),
                            'ip_subquery'
                        )
                ])
                ->first();
        $browser = json_decode($data->browser_data, true);
        $device = json_decode($data->device_data, true);
        $countBrowser = CounterModel::where('browser', '<>', '')->count();
        $countDevice = CounterModel::where('device', '<>', '')->where("device", '<>', 'robot')->count();
        $topIP = CounterModel::select('ip', \DB::raw('count(*) as visits'))
            ->groupBy('ip')
            ->orderBy('visits', 'desc')
            ->limit(5)
            ->get();
        $countOs = CounterModel::where('os', '<>', '')->count();
        // Xoá thùng rác //
        $expiredDate = Carbon::now()->subDays(60);
        foreach ($this->table_delete as $model) {
            // đảm bảo model hợp lệ
            if (!class_exists($model)) {
                continue;
            }
            // lấy các bản ghi đã xoá mềm quá 30 ngày
            $rows = $model::onlyTrashed()
                ->where('deleted_at', '<=', $expiredDate)
                ->get();

            foreach ($rows as $row) {
                if (method_exists($row, 'trashed') && $row->trashed()) {
                    $row->forceDelete();
                }
            }
        }
        // Xoá log //
        UserLogModel::where('created_at', '<=', $expiredDate)->delete(); 
        $order = [];
        if(!empty(config('type.order'))){
            $order = OrdersModel::where('order_detail', '<>', '')->get();
        }

        return view('index.index', compact(
            'charts',
            'day',
            'month',
            'year',
            'browser',
            'countBrowser',
            'countOs',
            'device',
            'countDevice',
            'topIP',
            'order' 
        ));
    }
}