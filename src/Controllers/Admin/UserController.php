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
use NASANICORE\Core\Support\Facades\Auth;
use NASANICORE\Core\Support\Facades\File;
use NASANICORE\Core\Support\Facades\Hash;
use NASANICORE\Core\Support\Facades\Validator;
use NASANICORE\Core\Support\JsonResponse;
use NASANICORE\Models\UserModel;
use NASANICORE\Models\UserLimitModel;
use NASANICORE\Models\UserLogModel;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Core\Support\Facades\Flash;
use NASANICORE\Traits\TraitSave;
use NASANIPermission\Models\Role;

class UserController
{
    use JsonResponse, TraitSave;
    protected $loginpage;
    public function __construct()
    {
        $this->loginpage = config('auth.loginpage') ?? 'cover';
    }
    /* Login */
    public function login(Request $request)
    {
        // if (Auth::guard('admin')->check()) response()->redirect(url('index'));
        // dd(\Hash::make(123456));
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

                $row = UserLimitModel::select('id', 'login_ip', 'login_attempts', 'attempt_time', 'locked_time')
                    ->where('login_ip', $ip)
                    ->first();

                if (!empty($row)) {
                    $id_login = $row->id;
                    $time_now = time();
                    if ($row->locked_time > 0) {
                        $locked_time = $row->locked_time;
                        $delay_time = 15;
                        $interval = $time_now  - $locked_time;

                        if ($interval <= $delay_time * 60) {
                            $time_remain = $delay_time * 60 - $interval;
                            $error = __('admin.xinloivuilongdangnhaplaisau', ['minutes' => round($time_remain / 60)]);
                            return view("component.login.{$this->loginpage}", ['mess' => $error]);
                        } else {
                            $dataLimit['login_attempts'] = 0;
                            $dataLimit['attempt_time'] = $time_now;
                            $dataLimit['locked_time'] = 0;
                            UserLimitModel::where('id', $id_login)->update($dataLimit);
                        }
                    }
                }
                if ($error == '') {
                    if ($username == '' && $password == '') {
                        $error = __('admin.banchuanhaptenvamatkhau');
                        return view("component.login.{$this->loginpage}", ['mess' => $error]);
                    } else if ($username == '') {
                        $error = __('admin.banchuanhapten');
                        return view("component.login.{$this->loginpage}", ['mess' => $error]);
                    } else if ($password == '') {
                        $error = __('admin.banchuanhapmatkhau');
                        return view("component.login.{$this->loginpage}", ['mess' => $error]);
                    } else {
                        if (Auth::guard('admin')->attempt($credentials, $request->has('remember'))) {
                            $admin = Auth::guard('admin')->user();
                            $timenow = time();
                            $id_user = $admin->id;
                            $ip = request()->ip();
                            $token = md5(time());
                            $user_agent = $_SERVER['HTTP_USER_AGENT'];
                            $device = strtolower(agent()->deviceType());
                            $sessionhash = md5(sha1($admin->password . $admin->username));
                            UserLogModel::create(['id_user' => $id_user, 'ip' => $ip, 'timelog' => $timenow, 'user_agent' => $user_agent, 'device' => $device, 'operation' => 'login']);
                            UserModel::where('id', $id_user)->update(['login_session' => $sessionhash, 'lastlogin' => $timenow, 'user_token' => $token]);
                            UserLogModel::where('id', $id_user)->update(['login_session' => $sessionhash, 'lastlogin' => $timenow]);
                            $limitlogin = UserLimitModel::select('*')->where('login_ip', $ip)->first();
                            if (!empty($limitlogin) == 1) {
                                $id_login = $limitlogin->id;
                                UserLimitModel::where('id', $id_login)->update(['login_attempts' => 0, 'locked_time' => 0]);
                            }
                            session()->get(config('app.token'), true);
                            $secret_key = session()->get($sessionhash);
                            $admin->where('id', $admin->id)->update(['secret_key' => $secret_key]);
                            return response()->redirect(request()->query('redirect') ?? url('index'));
                        } else {
                            $login_failed = true;
                        }
                        if ($login_failed) {
                            $ip = Func::getRealIPAddress();
                            $row = UserLimitModel::select('*')
                                ->where('login_ip', $ip)
                                ->first();
                            if (!empty($row) == 1) {
                                $id_login = $row->id;
                                $attempt = $row->login_attempts;
                                $noofattmpt = 5;
                                if ($attempt < $noofattmpt) {
                                    $attempt = $attempt + 1;
                                    UserLimitModel::where('id', $id_login)->update(['login_attempts' => $attempt]);
                                    $no_ofattmpt = $noofattmpt + 1;
                                    $remain_attempt = $no_ofattmpt - $attempt;
                                    $error = __('admin.saithongtinconlanthu', ['count' => $remain_attempt]);
                                    return view("component.login.{$this->loginpage}", ['mess' => $error]);
                                } else {
                                    if ($row->locked_time == 0) {
                                        $attempt = $attempt + 1;
                                        $timenow = time();
                                        UserLimitModel::where('id', $id_login)->update(['login_attempts' => $attempt, 'locked_time' => $timenow]);
                                    } else {
                                        $attempt = $attempt + 1;
                                        UserLimitModel::where('id', $id_login)->update(['login_attempts' => $attempt]);
                                    }
                                    $delay_time = 15;
                                    $error = __('admin.hetsolanthuvuilongdangnhapsau', ['minutes' => $delay_time]);
                                    return view("component.login.{$this->loginpage}", ['mess' => $error]);
                                }
                            } else {
                                $timenow = time();
                                UserLimitModel::create(['login_ip' => $ip, 'login_attempts' => 1, 'attempt_time' => $timenow, 'locked_time' => 0]);
                                $remain_attempt = 5;
                                $error = __('admin.saithongtinconlanthu', ['count' => $remain_attempt]);
                                return view("component.login.{$this->loginpage}", ['mess' => $error]);
                            }
                        }
                    }
                }
            }
        } else {
            return view("component.login.{$this->loginpage}", ['items' => '']);
        }
    }

    public function manAdmin($com, $act, $type, Request $request)
    {
        $changepass = false;
        if (!empty($request->changepass) && ($request->changepass == 1)) {
            $changepass = true;
        } else {
            $changepass = false;
        }
        $item = UserModel::find(Auth::guard('admin')->user()->id);

        return view('user.admin.add', ['item' => $item, 'changepass' => $changepass]);
    }

    public function saveAdmin($com, $act, $type, Request $request)
    {
        if (!empty($request->input('id'))) {
            $id = Auth::guard('admin')->user()->id;
            if (!empty($request->changepass) && ($request->changepass == 1)) {
                $changepass = true;
            } else {
                $changepass = false;
            }
            $message = '';
            $response = array();
            $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
            $data = (!empty($request->data)) ? $request->data : null;
            if ($data) {
                foreach ($data as $column => $value) {
                    $data[$column] = htmlspecialchars(Func::sanitize($value));
                }
            }

            if (!empty($changepass)) {
                $old_pass = (!empty($request->oldpassword)) ? $request->oldpassword : '';
                $new_pass = (!empty($request->newpassword)) ? $request->newpassword : '';
                $renew_pass = (!empty($request->renewpassword)) ? $request->renewpassword : '';
                $admin = Auth::guard('admin')->user();
                /* Valid data */
                if (empty($old_pass)) {
                    $response['messages'][] = __('admin.matkhaucu_khongduoctrong');
                }

                if (!empty($old_pass)) {
                    if (!Hash::check($request->oldpassword, $admin->password)) {
                        $response['messages'][] = __('admin.matkhaucu_khongchinhxac');
                    }
                }

                if (empty($new_pass)) {
                    $response['messages'][] = __('admin.matkhaumoi_khongduoctrong');
                }

                if (!empty($new_pass) && empty($renew_pass)) {
                    $response['messages'][] = __('admin.xacnhanmatkhaumoi_khongduoctrong');
                }

                if (!empty($new_pass) && !empty($renew_pass) && !Func::isMatch($new_pass, $renew_pass)) {
                    $response['messages'][] = __('admin.xacnhanmatkhaumoi_khongtrungkhop');
                }

                if (!empty($response)) {
                    $response['status'] = 'danger';
                    $message = base64_encode(json_encode($response));
                    Flash::set('message', $message);
                    response()->redirect(linkReferer());
                }

                $data['password'] = Hash::make($request->newpassword);
                UserModel::where('id', $admin->id)->update($data);
                Auth::guard('admin')->logout();
                return transfer(__('admin.doimatkhauthanhcong'), true, url('loginAdmin'));
            } else {
                $birthday = $data['birthday'];
                $data['birthday'] = strtotime(str_replace("/", "-", $data['birthday']));

                if (!empty($data['username']) && !Func::isAlphaNum($data['username'])) {
                    $response['messages'][] = __('admin.taikhoanchiduocnhapchuthuongvaso');
                }

                if (!empty($data['username'])) {
                    if (Func::checkAccount($data['username'], 'username', 'user', $id)) {
                        $response['messages'][] = __('admin.taikhoandatontai');
                    }
                }

                if (empty($data['fullname'])) {
                    $response['messages'][] = __('admin.hotenkhongthetrong');
                }

                if (empty($data['email'])) {
                    $response['messages'][] = __('admin.emailkhongduoctrong');
                }

                if (!empty($data['email']) && !Func::isEmail($data['email'])) {
                    $response['messages'][] = __('admin.emailkhonghople');
                }

                if (!empty($data['email'])) {
                    if (Func::checkAccount($data['email'], 'email', 'user', $id)) {
                        $response['messages'][] = __('admin.emaildatontai');
                    }
                }

                if (!empty($data['phone']) && !Func::isPhone($data['phone'])) {
                    $response['messages'][] = __('admin.sodienthoaikhonghople');
                }

                if (empty($data['gender'])) {
                    $response['messages'][] = __('admin.chuachongioitinh');
                }

                if (empty($birthday)) {
                    $response['messages'][] = __('admin.ngaysinhkhongduoctrong');
                }

                if (!empty($birthday) && !Func::isDate($birthday)) {
                    $response['messages'][] = __('admin.ngaysinhkhonghople');
                }

                if (empty($data['address'])) {
                    $response['messages'][] = __('admin.diachikhongduoctrong');
                }

                if (!empty($response)) {
                    /* Flash data */
                    if (!empty($data)) {
                        foreach ($data as $k => $v) {
                            if (!empty($v)) {
                                Flash::set($k, $v);
                            }
                        }
                    }

                    /* Errors */
                    $response['status'] = 'danger';
                    $message = base64_encode(json_encode($response));
                    Flash::set('message', $message);
                    response()->redirect(url('admin', ['com' => $com, 'act' => 'man', 'type' => $type], ['page' => $request->page]));
                }

                /* Save data */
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
                if (Auth::guard('admin')->user()->update($data)) {
                    return transfer(__('admin.capnhatdulieuthanhcong'), true, linkReferer());
                } else {
                    return transfer(__('admin.capnhatdulieuthatbai'), false, linkReferer());
                }
            }
        }
    }

    /* Logout */
    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
            return response()->redirect(url('loginAdmin'));
        }
    }

    public function index()
    {
        $items = UserModel::where('role', '<>', 3)->paginate(10);
        $count = UserModel::where('role', '<>', 3)->count();
        return view('user.man_admin.index', compact('items', 'count'));
    }
    public function add()
    {
        $item = [];
        $roles = (config('type.users.permission')) ? Role::get()->toArray() : [];
        return view('user.man_admin.update', compact('item', 'roles'));
    }
    public function edit(Request $request)
    {
        $id = $request->get('id') ?? 0;
        $item = UserModel::find($id);
        $roles = (config('type.users.permission')) ? Role::get()->toArray() : [];
        return view('user.man_admin.update', compact('item', 'roles'));
    }
    public function save(Request $request): void
    {
        if ($request->input('id')) $this->editUser($request);
        else $this->saveUser($request);
    }

    protected function saveUser($request)
    {

        $validator = Validator::makeValidate($request, [
            'username' => 'unique:user,username;' . $request->input('username'),
            'fullname' => 'required',
            're-password' => 'same:password'
        ], [
            'username.unique' => __('admin.usernamedatontai'),
            'fullname.required' => __('admin.vuilongnhaphoten'),
            're-password.same' => __('admin.nhaplaimatkhaukhongchinhxac')
        ]);

        if ($validator->isFailed()) {
            foreach ($request->all() as $k => $v) Flash::set($k, $v);
            Flash::set('message', $validator->errors());
            response()->redirect(url('user.add'));
        }
        if (!empty($request->input('idrole'))) $role = Role::find($request->input('idrole'));
        else $role = [];
        $data['username'] = $request->input('username');
        $data['fullname'] = $request->input('fullname');
        $data['address'] = $request->input('address');
        $data['phone'] = $request->input('phone');
        $data['email'] = $request->input('email');
        $data['status'] = 'hienthi';
        $data['numb'] = 1;
        $user = UserModel::create($data);
        /* LOG */
        $this->log('Update User',$user->id,UserModel::class); 
        UserModel::where('id', $user->id)->update(['password' => Hash::make($request->input('password'))]);
        if (!empty($role) && config('type.users.permission')) $user->grantRole($role);
        transfer(__('admin.taotaikhoanthanhvienthanhcong'), 1, url('user'));
    }
    protected function editUser($request)
    {
        $id = $request->input('id');
        $user = UserModel::find($id);
        if (empty($user)) transfer(__('admin.taikhoanthanhvienkhongtontai'), 0, url('user'));
        if (!empty($request->input('password'))) {
            $validator = Validator::makeValidate($request, [
                're-password' => 'same:password'
            ], [
                're-password.same' => __('admin.nhaplaimatkhaukhongchinhxac')
            ]);
            if ($validator->isFailed()) {
                foreach ($request->all() as $k => $v) Flash::set($k, $v);
                Flash::set('message', $validator->errors());
                response()->redirect(url('user.add'));
            }
            $password = Hash::make($request->input('password'));
            if (!empty($password)) UserModel::where('id', $user->id)->update(['password' => $password]);
        } else {
            $validator = Validator::makeValidate($request, [
                'fullname' => 'required',
            ], [
                'fullname.required' => __('admin.vuilongnhaphoten'),
            ]);
            if ($validator->isFailed()) {
                foreach ($request->all() as $k => $v) Flash::set($k, $v);
                Flash::set('message', $validator->errors());
                response()->redirect(url('user.add'));
            }
            if (!empty($request->input('id_student_list'))) {
                $dataStudent = $request->input('id_student_list');
                $status = '';
                foreach ($dataStudent as $attr_column => $attr_value) {
                    if ($attr_value != "") {
                        $status .= $attr_value . ',';
                    }
                    $data['list_student'] = (!empty($status)) ? rtrim($status, ",") : "";
                }
            }
            $data['fullname'] = $request->input('fullname');
            $data['address'] = $request->input('address');
            $data['phone'] = $request->input('phone');
            $data['email'] = $request->input('email');
            $data['status'] = 'hienthi';
            $data['numb'] = 1;
            UserModel::where('id', $user->id)->update($data);
        }

        if (empty($request->input('password'))) {
            $role = $user->roles()->first() ?? Role::find($request->input('idrole'));
            $user->terminateToRole($role);
            $user->grantRole(Role::find($request->input('idrole')));
        }

        transfer(__('admin.capnhattaikhoanthanhvienthanhcong'), 1, url('user'));
    }

    public function delete(Request $request)
    {
        if (!empty($request->id)) {
            $id = $request->id;

            $row = UserModel::select('id')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                UserModel::where('id', $id)->delete();
            }
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);

            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = UserModel::select('id')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    UserModel::where('id', $id)->delete();
                }
            }
        }
        transfer(__('admin.xoataikhoanthanhvienthanhcong'), 1, url('user'));
    }
}
