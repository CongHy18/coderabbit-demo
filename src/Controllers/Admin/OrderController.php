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
use NASANICORE\Core\Support\Facades\File;
use NASANICORE\Models\OrdersModel;
use NASANICORE\Models\OrderHistoryModel;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Core\Support\Facades\Flash;
use NASANICORE\Core\Support\Facades\Validator;
use NASANICORE\Traits\TraitSave;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Helper\Sample;

class OrderController
{
    use TraitSave;
    public function man($com, $act, $type, Request $request)
    {
        $order_status = (isset($request->order_status)) ? htmlspecialchars($request->order_status) : 0;
        $order_payment = (isset($request->order_payment)) ? htmlspecialchars($request->order_payment) : 0;
        $order_date = (isset($request->order_date)) ? htmlspecialchars($request->order_date) : 0;
        $price_from = (isset($request->price_from)) ? htmlspecialchars($request->price_from) : 0;
        $price_to = (isset($request->price_to)) ? htmlspecialchars($request->price_to) : 0;
        $city = (isset($request->id_city)) ? htmlspecialchars($request->id_city) : 0;
        $ward = (isset($request->id_wards)) ? htmlspecialchars($request->id_wards) : 0;
        $keyword = (isset($request->keyword)) ? htmlspecialchars($request->keyword) : '';
        $query = OrdersModel::selectRaw('id,numb,code,created_at,order_payment,total_price,order_status')
            ->selectRaw('JSON_UNQUOTE(JSON_EXTRACT(info_user, "$.fullname")) AS fullname')
            ->selectRaw('JSON_UNQUOTE(JSON_EXTRACT(info_user, "$.email")) AS email')
            ->selectRaw('JSON_UNQUOTE(JSON_EXTRACT(info_user, "$.phone")) AS phone')
            ->where('id', '<>', 0);

        if (!empty($order_status)) $query->where('order_status', $order_status);
        if (!empty($order_payment)) $query->where('order_payment', $order_payment);

        if (!empty($order_date)) {
            $order_date = explode(" to ", $order_date);
            $date_from = Carbon::createFromFormat('d/m/Y', $order_date[0])->startOfDay()->toDateTimeString();
            $date_to = Carbon::createFromFormat('d/m/Y', $order_date[1])->endOfDay()->toDateTimeString();
            $query->where('created_at', '<=', $date_to);
            $query->where('created_at', '>=', $date_from);
        }
        if (!empty($price_from) && !empty($price_to)) {
            $query->where('total_price', '<=', $price_to);
            $query->where('total_price', '>=', $price_from);
        }
        if (!empty($city)) $query->whereRaw('JSON_UNQUOTE(JSON_EXTRACT(info_user, "$.province")) = ?', array($city));
        if (!empty($ward)) $query->whereRaw('JSON_UNQUOTE(JSON_EXTRACT(info_user, "$.ward")) = ?', array($ward));
        if (!empty($keyword)) $query->where(function ($query) use ($keyword) {
            $query->where('code', $keyword)
                ->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(info_user, "$.email")) LIKE ?', ['%' . $keyword . '%'])
                ->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(info_user, "$.fullname")) LIKE ?', ['%' . $keyword . '%'])
                ->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(info_user, "$.phone")) LIKE ?', ['%' . $keyword . '%']);
        });
        $items = $query->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10);
        return view('order.man.man', ['items' => $items]);
    }

    public function edit($com, $act, $type, Request $request)
    {
        $id = (isset($request->id)) ? htmlspecialchars($request->id) : 0;
        $item = OrdersModel::select('*')
            ->where('id', $id)
            ->first();
        $history = OrderHistoryModel::select('*')
            ->where('id_order', $id)
            ->orderBy('id', 'desc')
            ->get();
        $infoUser = json_decode($item['info_user'], true);
        $infoOrder = json_decode($item['order_detail'], true);
        return view('order.man.add', ['item' => $item, 'infoUser' => $infoUser, 'infoOrder' => $infoOrder, 'history' => $history]);
    }

    public function save($com, $act, $type, Request $request)
    {
        if (!empty($request->csrf_token)) {
            $message = '';
            $response = array();
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $data = (!empty($request->data)) ? $request->data : null;
            if ($data) {
                foreach ($data as $column => $value) {
                    if (strpos($column, 'content') !== false || strpos($column, 'desc') !== false) {
                        $data[$column] = htmlspecialchars(Func::sanitize($value, 'iframe'));
                    } else {
                        $data[$column] = htmlspecialchars(Func::sanitize($value));
                    }
                }
            }
            if (!empty($response)) {
                if (!empty($data)) {
                    foreach ($data as $k => $v) {
                        if (!empty($v)) {
                            Flash::set($k, $v);
                        }
                    }
                }
                $response['status'] = 'danger';
                $message = base64_encode(json_encode($response));
                Flash::set('message', $message);
                response()->redirect(linkReferer());
            }
            if (!empty($id)) {
                if (OrdersModel::where('id', $id)->update($data)) {
                    /* LOG */
                    $this->log('Update Order',$data,OrdersModel::class); 
                    $history['id_order'] = $id;
                    $history['order_status'] = $data['order_status'];
                    $history['notes'] = $data['notes'];
                    OrderHistoryModel::create($history);
                    return $this->linkRequest($com, 'man', $type, $id, $request);
                } else {
                    return $this->linkRequest($com, 'man', $type, $id, $request);
                }
            } else {
                $itemSave = OrdersModel::create($data);
                if (!empty($itemSave)) {
                    $id_insert = $itemSave->id;
                    return $this->linkRequest($com, 'man', $type, $id_insert, $request);
                } else {
                    return transfer(__('admin.themdulieuthatbai'), false, linkReferer());
                }
            }
        }
    }

    public function delete($com, $act, $type, Request $request)
    {
        if (!empty($request->id)) {
            $id = $request->id;
            $row = OrdersModel::where('id', $id)->delete();
            OrderHistoryModel::where('id_order', $id)->delete();
            /* LOG */
            $this->log('Delete Order',$row,OrdersModel::class); 
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);

            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = OrdersModel::where('id', $id)->delete();
                OrderHistoryModel::where('id_order', $id)->delete();
                /* LOG */
                $this->log('Delete Order',$row,OrdersModel::class); 
            }
        }
        response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type],['page'=>$request->page]));
    }

    public function manExcel($com, $act, $type, Request $request)
    {
        $id = $request->id;
        $ordeCodeOne = '';
        $rows = OrdersModel::select('*')
            ->where('id', $id)
            ->orderBy('numb', 'asc')
            ->first();

        $infoOrder = json_decode($rows['order_detail'], true);
        $infoUser = json_decode($rows['info_user'], true);

        $city = CityModel::select('*')
            ->where('id', $infoUser['province'])
            ->first();

        $ward = WardModel::select('*')
            ->where('id', $infoUser['ward'])
            ->first();

        $orderStatus = OrderStatusModel::select('namevi')
            ->where('id', $rows['order_status'])
            ->first();

        $orderPayment = NewsModel::select('namevi')
            ->where('id', $rows['order_payment'])
            ->first();

        if (!empty($rows)) {
            $ordeCodeOne =  $rows['code'];
           
            $array_columns = array(
                'numb' => 'STT',
                'name' => "Sản phẩm",
                'qty' => "Số lượng",
                'price' => "Giá",
                'sum' => "Thành tiền"
            );
            $array_width = [5, 50, 15, 15, 30];
            // Tạo một đối tượng spreadsheet mới
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Thêm đoạn văn bản vào 3 dòng đầu tiên
            $sheet->setCellValue('A1', "THÔNG TIN ĐƠN HÀNG");
            $sheet->setCellValue('A3', 'Họ tên: ' . $infoUser['fullname']);
            $sheet->setCellValue('A4', 'Điện thoại: ' . $infoUser['phone']);
            $sheet->setCellValue('A5', 'Tỉnh/thành phố: ' . $city['namevi']);
            $sheet->setCellValue('A6', 'Phường/xã: ' . $ward['namevi']);
            $sheet->setCellValue('A7', 'Địa chỉ: ' . $infoUser['address']);

            $sheet->setCellValue('D3', 'Mã đơn hàng:');
            $sheet->setCellValue('E3', $rows['code']);
            $sheet->setCellValue('D4', 'Email:');
            $sheet->setCellValue('E4', $infoUser['email']);
            $sheet->setCellValue('D5', 'Ngày đặt:');
            $sheet->setCellValue('E5', $rows['created_at']);
            $sheet->setCellValue('D6', 'Tình trạng:');
            $sheet->setCellValue('E6', $orderStatus['namevi']);
            $sheet->setCellValue('D7', 'HT thanh toán:');
            $sheet->setCellValue('E7', $orderPayment['namevi']);

            // Gộp các ô cho đoạn văn bản
            $sheet->mergeCells('A1:E1');
            $sheet->mergeCells('A3:C3');
            $sheet->mergeCells('A4:C4');
            $sheet->mergeCells('A5:C5');
            $sheet->mergeCells('A6:C6');
            $sheet->mergeCells('A7:C7');

            // Áp dụng kiểu dáng cho đoạn văn bản
            $textStyle = [
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'size' => 14
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrap' => true
                ],
            ];

            $textStyle1 = [
                'font' => [
                    'size' => 11,
                ],
                'alignment' => [
                    // 'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrap' => true
                ],
            ];
            $sheet->getStyle('A1:E1')->applyFromArray($textStyle);
            $sheet->getStyle('A3:C3')->applyFromArray($textStyle1);
            $sheet->getStyle('A4:C4')->applyFromArray($textStyle1);
            $sheet->getStyle('A5:C5')->applyFromArray($textStyle1);
            $sheet->getStyle('A6:C6')->applyFromArray($textStyle1);
            $sheet->getStyle('A7:C7')->applyFromArray($textStyle1);

            $sheet->getStyle('D3:E7')->applyFromArray($textStyle1);

            // Tiêu đề
            $rowIndex = 9;
            $colIndex = 'A';
            foreach ($array_columns as  $cellValue) {
                $sheet->setCellValue($colIndex . $rowIndex, $cellValue);
                $colIndex++;
            }

            // Điền dữ liệu vào sheet bắt đầu từ dòng thứ tư
            $rowIndex = 10;
            foreach ($infoOrder as $key => $v) {
                $colIndex = 'A';
                $num = 1;
                foreach ($array_columns as $k => $cellValue) {
                    if ($k == 'numb') {
                        $sheet->setCellValue($colIndex . $rowIndex, $num);
                    } else if ($k == 'sum') {
                        $sheet->setCellValue($colIndex . $rowIndex, $v['price'] * $v['qty']);
                    } else {
                        $sheet->setCellValue($colIndex . $rowIndex, $v[$k]);
                    }
                    $colIndex++;
                    $num++;
                }
                $rowIndex++;
            }

            // Áp dụng kiểu dáng cho tiêu đề
            $headerStyle = [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '000000'],
                    'name' => 'Arial',
                    'bold' => true,
                    'italic' => false,
                    'size' => 11
                ],
                /*
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF4CAF50'],
                ],
                */
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ];
            $sheet->getStyle('A9:E9')->applyFromArray($headerStyle);

            // Áp dụng kiểu dáng cho dữ liệu
            $dataStyle = [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrap' => true
                ],
            ];

            $sheet->getStyle('A10:E' . ($rowIndex))->applyFromArray($dataStyle)->getAlignment()->setWrapText(true);

            /* Tổng tiền */
            $sheet->mergeCells('A' . $rowIndex . ':D' . $rowIndex);
            $sheet->setCellValue('A' . $rowIndex, "Tổng tiền");
            $sheet->setCellValue('E' . $rowIndex, $rows['total_price']);
            // Áp dụng kiểu dáng cho tổng tiền
            $headerStyle = [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '000000'],
                    'name' => 'Calibri',
                    'bold' => true,
                    'italic' => false,
                    'size' => 11
                ],
                'alignment' => [
                    'horizontal' => Alignment::VERTICAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ];
            $sheet->getStyle('A' . $rowIndex . ':E' . $rowIndex)->applyFromArray($headerStyle);
            $rowIndex++;

            // Thiết lập độ rộng cột

            foreach (range('A', 'E') as $k => $columnID) {
                $sheet->getColumnDimension($columnID)->setWidth($array_width[$k]);
            }

            // Thiết lập header để tải xuống file Excel
            $fileNameOder = 'don-hang-' . $ordeCodeOne . '-' . time();
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileNameOder . '.xlsx"');
            header('Cache-Control: max-age=0');

            // Tạo đối tượng writer để ghi file Excel
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
        } else {
            return transfer('Đơn hàng không tồn tại.', false, linkReferer());
        }
    }
}