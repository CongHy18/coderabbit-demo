<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.1 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Controllers\Web;

use NASANICORE\Controllers\Controller;
use NASANICORE\Core\Support\Facades\Email;
use Illuminate\Http\Request;
use NASANICORE\Core\Support\Facades\Auth;
use NASANICORE\Core\Support\Facades\File;
use NASANICORE\Core\Support\Facades\Hash;
use NASANICORE\Core\Support\Facades\Validator;
use NASANICORE\Core\Support\JsonResponse;
use NASANICORE\Models\MemberModel;
use NASANICORE\Models\OrdersModel;
use NASANICORE\Models\ProductModel;
use NASANICORE\Models\OrderHistoryModel;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Core\Support\Facades\Nina;
use NASANICORE\Core\Support\Facades\Flash;
use NASANICORE\Traits\TraitSave;
use NASANICORE\Core\Support\Facades\View;

class MemberController
{

    use JsonResponse, TraitSave;
    protected $loginpage;
    protected $type;
    public function __construct()
    {
        $this->type = 'member';
        $this->loginpage = config('auth.loginpage') ?? 'cover';
    }
    /* registration */
    public function registration(Request $request)
    {
        if ($request->isMethod('post')) {
            if (!empty($request->csrf_token)) {
                $this->addmember($request);
            }
        } else {
            return View::share(['com' => $this->type])->view('member.registration');
        }
    }

    /* Login */
    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            if (!empty($request->csrf_token)) {
                $credentials = [
                    'username' => $request->username,
                    'password' => $request->password,
                ];
                $username = (!empty($request->username)) ? $request->username : '';
                $password = (!empty($request->password)) ? $request->password : '';

                $error = "";
                $success = "";
                $login_failed = false;
                $ip = request()->ip();

                if ($error == '') {
                    if ($username == '' && $password == '') {
                        $error = "Bạn chưa nhập <b>Tên đăng nhập</b> và <b>Mật khẩu</b>";
                        return view("member.{$this->loginpage}", ['mess' => $error]);
                    } else if ($username == '') {
                        $error = "Bạn chưa nhập <b>Tên đăng nhập</b>";
                        return view("member.{$this->loginpage}", ['mess' => $error]);
                    } else if ($password == '') {
                        $error = "Bạn chưa nhập <b>Mật khẩu</b>";
                        return view("member.{$this->loginpage}", ['mess' => $error]);
                    } else {
                        if (Auth::guard('member')->attempt($credentials, $request->has('remember'))) {
                            $member = Auth::guard('member')->user();

                            if ($member->status == '') {
                                Auth::guard('member')->logout();
                                // transfer('<b>Tài khoản chưa kích hoạt</b>. Vui lòng đợi kích hoạt tài khoản tài khoản hoặc liên hệ trực tiếp với chúng tôi.',false,url('member.login'));
                                foreach ($request->all() as $k => $v) Flash::set($k, $v);
                                $error = "<b>Tài khoản chưa kích hoạt</b>. Vui lòng đợi kích hoạt tài khoản tài khoản hoặc liên hệ trực tiếp với chúng tôi.";
                                return view("member.{$this->loginpage}", ['mess' => $error]);
                            } else {
                                $timenow = time();
                                $id_user = $member->id;
                                $ip = request()->ip();
                                $token = md5(time());
                                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                                $device = strtolower(agent()->deviceType());
                                $sessionhash = md5(sha1($member->password . $member->username));
                                session()->get(config('app.token'), true);

                                if (session()->has("lastUrl")) {
                                    transfer('Đăng nhập tài khoản thành công', 1, session()->get('lastUrl'));
                                    session()->unset("lastUrl");
                                } else {
                                    transfer('Đăng nhập tài khoản thành công', 1, url('home'));
                                }
                            }
                        } else {
                            $login_failed = true;
                        }
                        if ($login_failed) {
                            $ip = Func::getRealIPAddress();
                            $timenow = time();
                            $remain_attempt = 5;
                            $error = '';
                            // transfer('Đăng nhập tài khoản thất bại',false,url('member.login')); 
                            foreach ($request->all() as $k => $v) Flash::set($k, $v);
                            $error = "Đăng nhập tài khoản thất bại, <b>Tên đăng nhập</b> hoặc <b>Mật khẩu</b> không đúng.";
                            return view("member.{$this->loginpage}", ['mess' => $error]);
                        }
                    }
                }
            }
        } else {
            return view("member.{$this->loginpage}", ['items' => '', 'mess' => '']);
        }
    }

    /* forgot password */
    public function forgotpass(Request $request)
    {
        $email = (!empty($request->email)) ? $request->email : '';
        $code = (!empty($request->code)) ? $request->code : '';
        if ($request->isMethod('post')) {
            if (!empty($request->csrf_token)) {

                // $username = (!empty($request->username)) ? $request->username : '';
                // $email = (!empty($request->email)) ? $request->email : '';

                $validator = Validator::makeValidate($request, [
                    'email' => 'required|email',
                ], [
                    'email.required' => '* Vui lòng nhập email',
                    'email.email' => 'Email không đúng định dạng',
                ]);
                if (!empty($email)) {
                    $checkemail = MemberModel::where('email', '=', $email)->first();
                    if (empty($checkemail)) {
                        //$response['messages'][] = 'Tên đăng nhập hoặc/và email không tồn tại';
                        transfer('Email không tồn tại', 1, url('member.forgotpass'));
                        return false;
                    }
                }
                if ($validator->isFailed()) {
                    foreach ($request->all() as $k => $v) Flash::set($k, $v);
                    Flash::set('messageforgot', $validator->errors());
                    response()->redirect(url('member.forgotpass'));
                }

                $checkmember = MemberModel::where('email', $email)->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])->first();

                if (!empty($checkmember)) {
                    $remember_token = time() + 3600;
                    MemberModel::where('email', $email)->update(['remember_token' => $remember_token]);

                    // $newpass = strtoupper(Func::stringRandom(8));
                    // $newpassMD5 = Hash::make($newpass);
                    $dataEmail['email'] = $email;
                    $dataEmail['username'] = $checkmember['username'];
                    $dataEmail['fullname'] = $checkmember['fullname'];
                    $dataEmail['linkforgotpass'] = rtrim(config('app.asset'), config('app.site_path') . '/') . url('member.forgotpass', null, ['email' => $email, 'code' => $remember_token]);
                    // //$memberSave = MemberModel::create($dataEmail);

                    // MemberModel::where('email', '=', $email)->update(['password' => $newpassMD5]);
                    $user = $checkmember['username'];
                    $arrayEmail = null;

                    $optCompany = json_decode(Func::setting('options'), true);
                    $company = Func::setting();
                    $subject = "Thông tin yêu cầu cấp lại mật khẩu từ " . $company['namevi'];
                    $arrayEmail = array(
                        "dataEmail" => array(
                            "name" => $user,
                            "email" => $email,
                        )
                    );
                    $message = Email::markdown('member.sendforotpass', $dataEmail);
                    if (Email::send("customer", $arrayEmail, $subject, $message, '', $optCompany, $company)) {
                        return transfer('Yêu cầu cấp lại mật khẩu đã được gửi về mail.<br/> Vui lòng kiểm tra email ' . $email, 1, url('member.login'));
                    } else {
                        return transfer('Lấy lại mật khẩu thất bại, bạn đã nhập sai thông tin', 1, url('member.forgotpass'));
                    }
                } else {
                    transfer('Lấy lại mật khẩu thất bại, tài khoản chưa được kích hoạt.', 1, url('member.forgotpass'));
                }
            }
        } else if (!empty($email) && !empty($code)) {
            $thongbao = "";
            $checkemail = MemberModel::where('email', '=', $email)->where('remember_token', '=', $code)->first();
            if (empty($checkemail)) {
                $thongbao = "Yêu cầu không tồn tại trên hệ thống. Vui lòng kiểm tra lại.";
            } else {
                if ($checkemail['remember_token'] < time()) {
                    $thongbao = "Yêu cầu cấp lại mật khẩu đã hết hạn.";
                }
            }

            return view('member.resetpass', compact('thongbao'));
        } else {
            return view('member.forgotpass');
        }
    }
    /* reset password */
    public function resetpass(Request $request)
    {
        $email = (!empty($request->email)) ? $request->email : '';
        $code = (!empty($request->code)) ? $request->code : '';
        if ($request->isMethod('post')) {
            if (!empty($request->csrf_token)) {
                $validator = Validator::makeValidate($request, [
                    'new-password' => 'required|min:5',
                    'new-password-confirm' => 'required|same:new-password'
                ], [
                    'new-password.required' => '* Nhập mật khẩu mới',
                    'new-password.min' => '* Mật khẩu mới phải có ít nhất 5 ký tự',
                    'new-password-confirm.required' => '* Nhập lại mật khẩu mới',
                    'new-password-confirm.same' => '* Nhập lại mật khẩu không chính xác'
                ]);

                $new_pass = (!empty($request->input('new-password'))) ? $request->input('new-password') : '';

                if ($validator->isFailed()) {
                    foreach ($request->all() as $k => $v) Flash::set($k, $v);
                    Flash::set('message', $validator->errors());
                    response()->redirect(url('member.forgotpass') . '?email=' . $email . '&' . 'code=' . $code);
                }

                $checkemail = MemberModel::where('email', '=', $email)->where('remember_token', '=', $code)->first();
                if (!empty($checkemail)) {
                    $password = Hash::make($new_pass);
                    $dataUpdate = array();
                    $dataUpdate['password'] = $password;
                    $dataUpdate['remember_token'] = '';
                    if (MemberModel::where('id', $checkemail['id'])->update($dataUpdate)) {
                        transfer('Đặt lại mật khẩu thành công', true, url('member.login'));
                    }
                } else {
                    transfer('Đặt lại mật khẩu thất bại', false, url('member.forgotpass'));
                }
            }
        }
    }

    // đăng ký
    protected function addmember($request)
    {
        $validator = Validator::makeValidate($request, [
            'username' => 'required|unique:member,username;' . $request->input('username'),
            // 'phone' => 'required|min:5|max:5|unique:member,phone;' . $request->input('phone'),
            'email' => 'required|unique:member,email;' . $request->input('email'),
            'fullname' => 'required',
            // 'address' => 'required',
            'password' => 'required|min:5',
            // 're-password' => 'same:password'
        ], [
            'username.unique' => '*Tên đăng nhập đã tồn tại',
            // 'phone.unique' => '*Số điện thoại đã tồn tại',
            // 'phone.min' => '*Số điện thoại không hợp lệ',
            // 'phone.max' => '*Số điện thoại không hợp lệ',
            'username.required' => '* Vui lòng nhập tên đăng nhập',
            'email.unique' => '*Email đã tồn tại',
            'fullname.required' => '* Vui lòng nhập họ tên',
            'email.required' => '* Vui lòng nhập Email',
            // 'phone.required' => '* Vui lòng nhập Số điện thoại',
            // 'address.required' => '* Vui lòng nhập địa chỉ',
            'password.required' => '*Vui lòng nhập mật khẩu',
            'password.min' => '*Mật khẩu phải có ít nhất 5 ký tự',
            // 're-password.same' => '*Nhập lại mật khẩu không chính xác'
        ]);
        $data['username'] = $request->input('username');
        // $data['phone'] = $request->input('phone');
        $data['fullname'] = $request->input('fullname');
        // $data['address'] = $request->input('address');
        $data['email'] = $request->input('email');
        $data['status'] = '';
        $data['numb'] = 1;

        if ($validator->isFailed()) {
            foreach ($request->all() as $k => $v) Flash::set($k, $v);
            Flash::set('message', $validator->errors());
            response()->redirect(url('member.registration'));
        }

        // if (!empty($request->input('phone'))) {
        //     if (!empty($request->input('phone')) && !Func::isPhone($data['phone'])) {
        //         transfer('Số điện thoại không hợp lệ.', false, linkReferer());
        //         return false;
        //     }
        // }

        if (!empty($request->input('email'))) {
            if (!empty($request->input('email')) && !Func::isEmail($data['email'])) {
                transfer('Email không hợp lệ.', false, linkReferer());
                return false;
            }
        }

        $role = [];
        $user = MemberModel::create($data);
        MemberModel::where('id', $user->id)->update(['password' => Hash::make($request->input('password'))]);
        //if(!empty($role) && config('type.users.permission')) $user->grantRole($role);

        if (!empty($user)) {
            // $this->sendActivation($user->id);
            transfer('Đăng ký tài khoản thành công. <br/>Vui lòng truy cập email để kích hoạt tài khoản hoặc liên hệ trực tiếp với chúng tôi', 1, url('member.login'));
        } else {
            transfer('Đăng ký tài khoản thất bại. Vui lòng thử lại sau.', false, linkReferer());
        }
    }

    // Gửi mail active tài khoán
    public function sendActivation($id)
    {
        $user = MemberModel::find($id);
        /* Gán giá trị gửi email */
        //

        $data['fullname'] = $user['fullname'];
        $data['email'] = $user['email'];
        $data['confirm_code'] = strtoupper(Func::stringRandom(8));
        $data['linkactive'] = rtrim(config('app.asset'), config('app.site_path') . '/') . url('member.useractive', null, ['id' => $id, 'code' => $data['confirm_code']]);
        $data['numb'] = 1;
        $checkmember = MemberModel::where('id', '=', $id)->first();
        MemberModel::where('id', $user->id)->update(['confirm_code' => $data['confirm_code']]);
        if (!empty($checkmember)) {
            $user = $checkmember['id'];
            $arrayEmail = null;
            $optCompany = json_decode(Func::setting('options'), true);
            $company = Func::setting();
            $subject = "Thư kích hoạt tài khoản từ " . $company['namevi'];
            $arrayEmail = array(
                "dataEmail" => array(
                    "name" => $data['fullname'],
                    "email" => $data['email'],
                )
            );
            $message = Email::markdown('member.sendactive', $data);
            Email::send("customer", $arrayEmail, $subject, $message, '', $optCompany, $company);
        }
    }

    /* registration */
    public function useractive(Request $request)
    {
        $id = $request->input('id');
        $code = $request->input('code');
        $checkmember = MemberModel::where('id', '=', $id)->first();
        if (!empty($checkmember)) {
            if ($checkmember['confirm_code'] == $code) {
                MemberModel::where('id', $id)->update(['confirm_code' => '', 'status' => 'hienthi']);
                transfer('Chúc mừng bạn đã kích hoạt tài khoản thành công!', 1, url('member.login'));
            } else {
                transfer('Kích hoạt tài khoản thất bại. Vui lòng liên hệ lại với chúng tôi!', false, linkReferer());
            }
        }
    }

    /* Đăng xuất */
    public function logout()
    {
        if (Auth::guard('member')->check()) {
            Auth::guard('member')->logout();
            transfer('Đăng xuất tài khoản thành công', 1, url('home'));
        }
    }

    public function orders(Request $request)
    {

        if ($request->query('code')) {
            $id_user = Auth::guard('member')->user()->id ?? 0;
            $order_detail = OrdersModel::where('code', $request->query('code'))->where('id_user', $id_user)->first();
            if (empty($order_detail)) response()->redirect(url('member.orders'));


            $id = $order_detail->id ?? 0;

            $item = OrdersModel::select('*')
                ->where('id', $id)
                ->first();
            $history = OrderHistoryModel::select('*')
                ->where('id_order', $id)
                ->orderBy('id', 'desc')
                ->get();

            $infoUser = $order_detail['info_user'];
            $infoOrder = json_decode($order_detail['order_detail'] ?? [], true);
            return view('member.orders_detail', ['order_detail' => $order_detail, 'infoUser' => $infoUser, 'infoOrder' => $infoOrder, 'item' => $item, 'history' => $history, 'action' => 'order']);
        } else {
            $id_user = \Auth::guard('member')->user()->id ?? 0;
            $orders = OrdersModel::where('id_user', $id_user)
                ->orderBy('id', 'desc');
            if ($request->query('status') > 0) {
                $orders = $orders->where('order_status', $request->query('status'));
            }
            $orders = $orders->paginate(12);
            $orderStatus = \NASANICORE\Models\OrderStatusModel::all();
            return view('member.orders', ['orders' => $orders, 'action' => 'order', 'orderStatus' => $orderStatus]);
        }
    }

    public function viewedProducts(Request $request)
    {

        $product = Func::getViewProduct();
        return view('member.viewedProducts', ['product' => $product, 'action' => 'viewed-products']);
    }

    // Xem thông tin member và cập nhật
    public function infomember(Request $request)
    {
        if (!empty($request->action) && ($request->action == 'changepass')) {
            $changepass = true;
        } else {
            $changepass = false;
        }

        if ($request->isMethod('post')) {
            if (!empty($request->csrf_token)) {
                $id = $request->input('id');
                $user = MemberModel::find($id);
                if (empty($user)) transfer('Cập nhật thông tin thất bại.', 0, url('member.info'));

                if ($changepass) {
                    $validator = Validator::makeValidate($request, [
                        'old-password' => 'required',
                        'new-password' => 'required|min:5',
                        'new-password-confirm' => 'required|same:new-password'
                    ], [
                        'old-password.required' => '* Nhập mật khẩu cũ',
                        'new-password.required' => '* Nhập mật khẩu mới',
                        'new-password.min' => '* Mật khẩu mới phải có ít nhất 5 ký tự',
                        'new-password-confirm.required' => '* Nhập lại mật khẩu mới',
                        'new-password-confirm.same' => '* Nhập lại mật khẩu không chính xác'
                    ]);

                    $old_pass = (!empty($request->input('old-password'))) ? $request->input('old-password') : '';
                    $new_pass = (!empty($request->input('new-password'))) ? $request->input('new-password') : '';

                    if ($validator->isFailed()) {
                        foreach ($request->all() as $k => $v) Flash::set($k, $v);
                        Flash::set('message', $validator->errors());
                        response()->redirect(url('member.info') . '?action=changepass');
                    }

                    if (!empty($old_pass)) {
                        if (!Hash::check($old_pass, $user->password)) {
                            transfer('Mật khẩu cũ không chính xác', 0, linkReferer());
                            return false;
                        }
                    }

                    $password = Hash::make($new_pass);
                    if (MemberModel::where('id', $user->id)->update(['password' => $password])) {
                        Auth::guard('member')->logout();
                        transfer('Cập nhật mật khẩu thành công', true, url('member.login'));
                    }
                } else {
                    $validator = Validator::makeValidate($request, [
                        'fullname' => 'required',
                        'email' => 'required',
                        'address' => 'required',
                    ], [
                        'fullname.required' => '* Họ và Tên không được để trống',
                        'email.required' => '* Email không được để trống',
                        'address.required' => '* Địa chỉ không được để trống',
                    ]);

                    if ($validator->isFailed()) {
                        foreach ($request->all() as $k => $v) Flash::set($k, $v);
                        Flash::set('message', $validator->errors());
                        response()->redirect(url('member.info'));
                    }

                    if (!empty($request->input('email'))) {
                        if (!empty($request->input('email')) && !Func::isEmail($request->input('email'))) {
                            transfer('Email không hợp lệ.', false, linkReferer());
                            return false;
                        }
                    }
                    if ($request->has('avatar')) {
                        $file = $request->file('avatar');
                        $filename = time() . $file->getClientOriginalName();
                        if ($file->storeAs('user', $filename)) {
                            $data['avatar'] = $filename;
                            if (File::exists(upload('user', Auth::guard('admin')->user()->avatar))) {
                                File::delete(upload('user', Auth::guard('admin')->user()->avatar));
                            }
                        }
                    }
                    $data['fullname'] = $request->input('fullname') ?? '';
                    $data['email'] = $request->input('email') ?? '';
                    $data['address'] = $request->input('address') ?? '';
                    $data['id_city'] = $request->data['id_city'] ?? 0;
                    $data['id_district'] = $request->data['id_district'] ?? 0;
                    $data['id_ward'] = $request->data['id_ward'] ?? 0;
                    $data['gender'] = $request->input('gender') ?? 0;
                    $data['birthday'] = $request->input('birthday') ?? '';

                    if (!empty($data['birthday'])) {
                        $data['birthday'] = \Carbon\Carbon::createFromFormat("d/m/Y", $data['birthday'])->startOfDay()->format("Y-m-d H:i:s");
                    }
                    MemberModel::where('id', $user->id)->update($data);
                    $rowDetail = MemberModel::select('*')
                        ->where('id', '=', $user->id)
                        ->first();
                    return view('member.info', ['rowDetail' => $rowDetail, 'thongbao' => '<i class="fa-solid fa-badge-check mr-2"></i><b>Cập nhật dữ liệu thành công.</b>', 'action' => 'info']);
                }
            }
        } else {
            $id = \Auth::guard('member')->user()->id ?? 0;
            $rowDetail = MemberModel::select('*')
                ->where('id', '=', $id)
                ->first();
            $action = $changepass ? 'changepass' : 'info';
            return view('member.info', ['rowDetail' => $rowDetail, 'thongbao' => '', 'action' => $action]);
        }
    }
}
