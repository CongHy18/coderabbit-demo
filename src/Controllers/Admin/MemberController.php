<?php
/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.1
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Controllers\Admin;
use Illuminate\Http\Request;
use NASANICORE\Core\Support\Facades\Auth;
use NASANICORE\Core\Support\Facades\File;
use NASANICORE\Core\Support\Facades\Hash;
use NASANICORE\Core\Support\Facades\Validator;
use NASANICORE\Core\Support\JsonResponse;
use NASANICORE\Models\MemberModel;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Core\Support\Facades\Flash;
use NASANICORE\Traits\TraitSave;

class MemberController
{
    use JsonResponse, TraitSave;

    public function index()
    {
        $items = MemberModel::where('id', '<>', 0)->paginate(10);
        $count = MemberModel::where('id', '<>', 0)->count();
        return view('member.man', compact('items', 'count'));
    }
    public function add()
    {
        $item = [];
        $roles = [];
        return view('member.add', compact('item', 'roles'));
    }
    public function edit(Request $request)
    {
        $id = $request->get('id') ?? 0;
        $item = MemberModel::find($id);
        $roles = [];
        return view('member.add', compact('item', 'roles'));
    }
    public function save(Request $request): void
    {
        if ($request->input('id')) $this->editUser($request);
        else $this->saveUser($request);
    }
    protected function saveUser($request)
    {
        $optCompany = json_decode(Func::setting('options'), true);

        $validator = Validator::makeValidate($request, [
            'username' => 'unique:member,username;' . $request->input('username'),
            'email' => 'unique:member,email;' . $request->input('email'),
            'phone' => 'unique:member,phone;' . $request->input('phone'),
            'fullname' => 'required',
            're-password' => 'same:password',
        ], [
            'username.unique' => __('admin.tendangnhapdatontai'),
            'phone.unique' => __('admin.sodienthoaidatontai'),
            'email.unique' => __('admin.emaildatontai'),
            'fullname.required' => __('admin.vuilongnhaphoten'),
            're-password.same' => __('admin.nhaplaimatkhaukhongchinhxac')
        ]);

        if ($validator->isFailed()) {
            foreach ($request->all() as $k => $v) Flash::set($k, $v);
            Flash::set('message', $validator->errors());
            response()->redirect(url('member.add'));
        }
        $role = [];
        $data['username'] = $request->input('username');
        $data['phone'] = $request->input('phone');
        $data['fullname'] = $request->input('fullname');
        $data['address'] = $request->input('address');
        $data['email'] = $request->input('email');
        $data['status'] = 'hienthi';
        $data['numb'] = 1;
        $user = MemberModel::create($data);
        /* LOG */
        $this->log('Create Member',$data,MemberModel::class); 
        MemberModel::where('id', $user->id)->update(['password' => Hash::make($request->input('password'))]);
        /* LOG */
        $this->log('Update Member',$data,MemberModel::class); 
        transfer(__('admin.taotaikhoankhachhangthanhcong'), 1, url('member'));
    }
    protected function editUser($request)
    {
        $id = $request->input('id');
        if (!empty($request->changepass) && ($request->changepass == 1)) {
            $changepass = true;
        } else {
            $changepass = false;
        }

        $user = MemberModel::find($id);
        if (empty($user)) transfer(__('admin.taotaikhoankhachhangkhongtontai'), 0, url('member'));

        if (!empty($request->input('password'))) {
            $validator = Validator::makeValidate($request, [
                're-password' => 'same:password'
            ], [
                're-password.same' => __('admin.nhaplaimatkhaukhongchinhxac')
            ]);
            if ($validator->isFailed()) {
                foreach ($request->all() as $k => $v) Flash::set($k, $v);
                Flash::set('message', $validator->errors());
                response()->redirect(url('member.add'));
            }
            $password = Hash::make($request->input('password'));
            $data['password'] = $password;
        }

        if (!$changepass) {
            $validator = Validator::makeValidate($request, [
                'fullname' => 'required',
            ], [
                'fullname.required' => __('admin.vuilongnhaphoten'),
            ]);

            if ($validator->isFailed()) {
                foreach ($request->all() as $k => $v) Flash::set($k, $v);
                Flash::set('message', $validator->errors());
                response()->redirect(url('member.add'));
            }
            $data['fullname'] = $request->input('fullname');
            $data['address'] = $request->input('address');
            $data['email'] = $request->input('email');
        }

        MemberModel::where('id', $user->id)->update($data);
        /* LOG */
        $this->log('Update Member',$data,MemberModel::class); 
        transfer(__('admin.capnhattaikhoankhachhangthanhcong'), 1, url('member'));
    }
    public function delete(Request $request)
    {
        if (!empty($request->id)) {
            $id = $request->id;
            $row = MemberModel::select('*')
                ->where('id', $id)
                ->first();
            if (!empty($row)) {
                MemberModel::where('id', $id)->delete();
            }
            /* LOG */
            $this->log('Delete Member',$row,MemberModel::class); 
        } elseif (!empty($request->listid)) {
            $listid = explode(",", $request->listid);

            for ($i = 0; $i < count($listid); $i++) {
                $id = htmlspecialchars($listid[$i]);
                $row = MemberModel::select('*')
                    ->where('id', $id)
                    ->first();
                if (!empty($row)) {
                    MemberModel::where('id', $id)->delete();
                }
                /* LOG */
                $this->log('Delete Member',$row,MemberModel::class); 
            }
        }
        transfer(__('admin.xoataikhoankhachhangthanhcong'), 1, url('member'));
    }
}