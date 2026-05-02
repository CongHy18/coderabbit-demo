<?php

/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Controllers\Web;

use Illuminate\Http\Request;
use NASANICORE\Cart\Model\CartModel;
use NASANICORE\Controllers\Controller;
use NASANICORE\Core\Support\Facades\Auth;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Facade\Cart;
use NASANICORE\Core\Support\Facades\Email;
use NASANICORE\Models\NewsModel;
use NASANICORE\Models\CityModel;
use NASANICORE\Models\WardModel;
use NASANICORE\Models\ProductModel;
use NASANICORE\Models\ProductPropertiesModel;
use NASANICORE\Core\Support\Facades\View;
use NASANICORE\Models\PropertiesModel;

class CartController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        \Seo::set('title', 'Giỏ hàng');
        \Seo::set('meta', 'noindex,nofollow');
    }
    public function handle($action, Request $request): void
    {
        match ($action) {
            'add-to-cart' => $this->addCart($request),
            'update-to-number' => $this->updateCart($request),
            'delete-to-cart' => $this->deleteCart($request),
            'delete-all-cart' => $this->deleteAllCart(),
            'get-ward' => $this->getWard($request),
            'send-to-cart' => $this->saveCart($request),
            'show-price' => $this->showPrice($request),
            'fetch-ward' => $this->fetchWard($request),
            default => 'unknown',
        };
    }

    protected function fetchWard(Request $request)
    {
        if (!empty($request->csrf_token)) {
            $parent_code = $request->get('parent_code') ?? -1;
            $wards = \NASANICORE\Models\Place\CityModel::find($parent_code)?->getWards->toArray();
            return view('component.sumoSelect', [
                'rows' => $wards,
                'id' => '',
                'datakind' => 'dataOrder',
                'element' => 'ward',
                'placeholder' => 'Chọn phường/xã',
            ]);
        }
    }
    protected function deleteAllCart()
    {
        Cart::destroy();
        transfer('Giỏ hàng của bạn đã được xóa thành công !', 1, url('home'));
    }
    protected function showPrice($request)
    {
        $id = $request->input('id', 0);
        $props = $request->input('properties', []);

        sort($props);
        $props = implode(',', $props);
        $row = ProductPropertiesModel::select(['regular_price', 'sale_price'])->where('id_parent', $id)->where('id_properties', $props)->first();

        if (empty($row)) {
            $row = ProductModel::select(['regular_price', 'sale_price'])->where('id', $id)->first();
        }

        return response()->json([
            'salePrice' => $row['sale_price'],
            'regularPrice' => $row['regular_price'],
        ]);
    }

    protected function getWard($request): void
    {
        $wards = \NASANICORE\Models\Place\CityModel::find($id)->getWards->toArray();
        response()->json(['wards' => $wards]);
    }
    public function showcart(Request $request)
    {
        $httt = NewsModel::where('type', 'hinh-thuc-thanh-toan')->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])->orderBy('id', 'desc')->get();
        $province = CityModel::all();
        $ward = WardModel::all();
        return View::share(['com' => $this->type])->view('giohang.index', compact('httt', 'province', 'ward'));
    }
    public function saveCart(Request $request)
    {
        $isMemberCheck = 0;
        if ($isMemberCheck) $idMember = Auth::guard('web')->user()->id;
        if (empty($request->get('dataOrder'))) return url('home');
        $dataOrder = $request->get('dataOrder');

        $address = !empty($dataOrder['address']) ? $dataOrder['address'] . ', ' : '';
        $province_text = !empty($dataOrder['province_text']) ? $dataOrder['province_text'] . ', ' : '';
        $ward_text = !empty($dataOrder['ward_text']) ? $dataOrder['ward_text'] . ', ' : '';

        $info_user['fullname'] = $dataOrder['fullname'] ?? '';
        $info_user['phone'] = $dataOrder['phone'] ?? '';
        $info_user['email'] = $dataOrder['email'] ?? '';
        $info_user['province'] = $dataOrder['province'] ?? 0;
        $info_user['ward'] = $dataOrder['ward'] ?? 0;
        $info_user['address'] = $address  . $province_text . $ward_text;
        $dataOrderSave['info_user'] = $info_user;
        $dataOrderSave['id_user'] = $idMember ?? 0;
        $dataOrderSave['order_payment'] = $dataOrder['payments'] ?? '';
        $dataOrderSave['requirements'] = $dataOrder['requirements'] ?? '';
        $dataOrderSave['numb'] = 1;
        $dataOrderSave['order_status'] = 1;
        $dataOrderSave['ship_price'] = 0;
        $dataOrderSave['temp_price'] = Cart::subtotalFloat();
        $dataOrderSave['total_price'] = Cart::priceTotalFloat();
        $dataOrderSave['code'] =  strtoupper(Func::stringRandom(10));
        $dataOrderSave['order_detail'] = Cart::content();
        $cartSave = CartModel::create($dataOrderSave);
        if (!empty($cartSave)) {
            Cart::destroy();
            $optCompany = json_decode(Func::setting('options'), true);
            $company = Func::setting();
            $arrayEmail = null;
            $subject = $subject = "Thông tin đơn hàng từ " . $company['namevi'];
            $message = Email::markdown('giohang.send', $cartSave);
            if (Email::send("admin", $arrayEmail, $subject, $message, '', $optCompany, $company)) {
                $arrayEmail = array(
                    "dataEmail" => array(
                        "name" => $info_user['fullname'],
                        "email" => $info_user['email']
                    )
                );
                Email::send("customer", $arrayEmail, $subject, $message, '', $optCompany, $company);
                return transfer('Thông tin đơn hàng đã được gửi thành công.', true, url('home'));
            } else {
                return transfer('Thông tin đơn hàng gửi thất bại.', false, url('home'));
            }
        } else {
            transfer('Thông tin đơn hàng gửi thất bại.', false, url('home'));
        }
    }
    protected function updateCart($request): void
    {
        $rowId = $request->rowId;
        $quantity = $request->quantity;
        $item = Cart::get($rowId);
        Cart::update($rowId, $quantity);
        $regular_price = Func::formatMoney($item->options->itemProduct->regular_price * $item->qty);
        $sale_price = Func::formatMoney($item->options->itemProduct->sale_price * $item->qty);
        $temp = Cart::subtotalFloat();
        $tempText = Func::formatMoney($temp);
        $total = Cart::priceTotalFloat();
        if (!empty($ship)) $total += $ship;
        $totalText = Func::formatMoney($total);
        response()->json(['max' => Cart::count(), 'regularPrice' => $regular_price, 'salePrice' => $sale_price, 'tempText' => $tempText, 'totalText' => $totalText]);
    }
    protected function deleteCart($request): void
    {
        $rowId = $request->input('rowId');
        Cart::remove($rowId);
        $tempText = Func::formatMoney(Cart::subtotalFloat());
        $total = Cart::priceTotalFloat();
        if (!empty($ship)) $total += $ship;
        $totalText = Func::formatMoney($total);
        response()->json(['max' => Cart::count(), 'tempText' => $tempText, 'totalText' => $totalText]);
    }
    protected function addCart($request): void
    {
        $idProduct = $request->input('id', 0);
        $qty = $request->input('quantity', 1);
        $properties = $request->input('properties', []);
        sort($properties);
        $itemProduct = ProductModel::find($idProduct);
        $code = md5(vsprintf('%s.%s.%s', [$idProduct, $itemProduct->namevi, json_encode($properties)]));
        if (!empty($properties)) {
            $getProperties = PropertiesModel::whereIn('id', $properties)->with('getListProperties')->get()->sortBy('getListProperties.numb')->values();
            $query = ProductPropertiesModel::select('regular_price', 'sale_price');
            foreach (array_values($properties) as $v) $query->whereRaw("FIND_IN_SET(?, id_properties)", [$v]);
            $getPrice = $query->where('id_parent', $idProduct)->first();
            if (!empty($getPrice)) {
                $itemProduct->regular_price = $getPrice->regular_price;
                $itemProduct->sale_price = $getPrice->sale_price;
            }
        }
        $data = [
            'id' => $itemProduct->id,
            'name' => $itemProduct->namevi,
            'price' => (!empty($itemProduct->sale_price)) ? $itemProduct->sale_price : $itemProduct->regular_price,
            'qty' => $qty,
            'weight' => 0,
            'options' => [
                'properties' => $getProperties ?? collect(),
                'code' => $code,
                'itemProduct' => $itemProduct
            ]
        ];
        if ($this->findProductInCart($code)->isNotEmpty()) {
            $rowId = $this->findProductInCart($code)->first()->rowId;
            $qtyOld = $this->findProductInCart($code)->first()->qty;
            Cart::update($rowId, ($qtyOld + $qty));
        } else {
            Cart::add($data);
        }
        response()->json(['max' => Cart::count()]);
    }
    protected function findProductInCart($id): \Illuminate\Support\Collection
    {
        return Cart::search(function ($cartItem) use ($id) {
            return $cartItem->options->code === (string)$id;
        });
    }
}
