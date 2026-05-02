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
use NASANICORE\Controllers\Controller;
use NASANICORE\Models\NewsModel;
use NASANICORE\Models\PhotoModel;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Core\Support\Facades\Email;
use NASANICORE\Models\ProductModel;
use NASANICORE\Models\NewslettersModel;
use NASANICORE\Traits\TraitSave;
use NASANICORE\Core\Support\Facades\View;



class ApiController
{
    use TraitSave;

    public function index(Request $request, $method = '')
    {
        match ($method) {
            'load-my-paging' => $this->LoadMyPaging($request),
            'newsletter-post' => $this->NewsletterPost($request),
            default => response()->json([
                'status' => 'error',
                'message' => 'Method không tồn tại'
            ]),
        };
    }
    public function token(Request $request)
    {
        $token = csrf_token();
        echo $token;
    }
    public function video(Request $request)
    {
        $id = (!empty($request->id)) ? htmlspecialchars($request->id) : 0;
        $video = NewsModel::select('id', 'link', 'photo', 'link', 'namevi')->where('id', $id)->orderBy('id', 'desc')->first();
        return view('ajax.video', ['video' => $video ?? []]);
    }

    public function code(Request $request)
    {
        $data = array();
        $arrayEmail = array();
        $code = Func::stringRandom(5);
        $data['code'] = $code;
        session()->set('CODELOGIN', $code);
        $subject = 'Thư liên hệ';
        $message = Email::markdown('component.code.send', $data);
        $optCompany = json_decode(Func::setting('options'), true);
        $company = Func::setting();
        Email::send("admin", $arrayEmail, $subject, $message, '', $optCompany, $company);
    }

    public function listview(Request $request)
    {
        $row = PhotoModel::select('id', 'link', 'backlink', 'keyword')
            ->where('type', 'cay-view')
            ->get();

        $array = array();
        if ($row) {
            foreach ($row as $value) {
                $url = mb_strtolower($value['link']);
                $url = str_replace('https://', '', $url);
                $url = str_replace('http://', '', $url);
                $url = str_replace('www.', '', $url);

                $backurl = mb_strtolower($value['backlink']);
                $backurl = str_replace('https://', '', $backurl);
                $backurl = str_replace('http://', '', $backurl);
                $backurl = str_replace('www.', '', $backurl);

                $linkweb = $url;
                $keyword_search = ($value['keyword']) ? $value['keyword'] : '';
                $backlink = $backurl;
                if ($linkweb) {
                    $array[] = array(
                        'keyword' => $keyword_search,
                        'url' => $linkweb,
                        'backlink' => $backlink
                    );
                }
            }
        }
        echo json_encode($array, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function LoadMyPaging(Request $request)
    {
        $type = $request->get('type_select', 'san-pham');
        $table = $request->get('table_select', 'product');
        $status = $request->get('status', 'hienthi');
        $perPage = $request->get('per_page', 1);
        $listId = $request->get('id_list', 0);
        $catId = $request->get('id_cat', 0);
        $format = $request->get('format', 'paging');
        $statuses = array_filter(explode(',', $status)) ?? ['hienthi'];
        $model = match ($table) {
            'news' => NewsModel::class,
            default => ProductModel::class,
        };

        $query = $model::where('type', $type);

        foreach ($statuses as $value) {
            $query->whereRaw('FIND_IN_SET(?, status)', [$value]);
        }

        $query->when($listId > 0, fn($q) => $q->where('id_list', $listId));
        $query->when($catId > 0, fn($q) => $q->where('id_cat', $catId));

        $result = $query->orderBy('numb', 'asc')->orderBy('id', 'desc')->paginate($perPage);

        $template = match ($type) {
            default => 'ajax.homeProduct',
        };

        return View::share('com', $type)->view($template, compact('result', 'format'));
    }


    public function NewsletterPost(Request $request)
    {
        $responseCaptcha = $request->input('cf-turnstile-response', '');
        $actionCaptcha = $request->input('form_type', '');
        $resultCaptcha = Func::checkRecaptcha($responseCaptcha);
        $successCaptcha = (!empty($resultCaptcha['success'])) ? $resultCaptcha['success'] : false;
        $testCaptcha = (!empty($resultCaptcha['test'])) ? $resultCaptcha['test'] : false;
        $dataNewsletter = (!empty($request->dataNewsletter)) ? $request->dataNewsletter : null;
        dd($responseCaptcha);
        if (($successCaptcha && $actionCaptcha == 'newsletter') || $testCaptcha) {
            foreach ($dataNewsletter as $column => $value) {
                $data[$column] = htmlspecialchars(Func::sanitize($value));
            }
            $data['subject'] = 'Nhận tin';
            $data['confirm_status'] = 1;
            $data['status'] = '1';
            $data['type'] = 'nhan-tin';
            $itemSave = NewslettersModel::create($data);
            if (!empty($itemSave)) {
                return transfer('Thông tin đăng ký nhận tin được gửi thành công.', true, linkReferer());
            } else {
                return transfer('Không thể gửi thông tin đăng ký nhận tin.', false, linkReferer());
            }
        } else {
            return transfer('Không thể gửi thông tin đăng ký nhận tin.', false, linkReferer());
        }
    }
}
