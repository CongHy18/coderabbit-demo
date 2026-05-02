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

use NASANICORE\Controllers\Controller;
use Illuminate\Http\Request;
use NASANICORE\Core\Support\Facades\BreadCrumbs;
use NASANICORE\Core\Support\Facades\View;
use NASANICORE\Core\Support\Facades\Func;
use NASANICORE\Core\Support\Facades\Email;
use NASANICORE\Core\Support\Facades\Seo;
use NASANICORE\Models\NewslettersModel;
use NASANICORE\Models\StaticModel;
use NASANICORE\Traits\TraitSave;
use Validator;

class ContactController extends  Controller
{
    use TraitSave;
    public function index(Request $request)
    {
        $contact = StaticModel::where('type', 'lien-he')
            ->first();
        $seoPage = $contact?->getSeo('static', 'save')->first();
        $seoPage['type'] = 'article';
        $titleMain =  $this->infoSeo('static', $this->type, 'title');

        BreadCrumbs::setBreadcrumb(type: $this->bre, title: __('web.' . $titleMain));
        Seo::setSeoData($seoPage, 'news');
        return View::share(['com' => $this->type])->view('contact.contact', ['contact' => $contact, 'titleMain' => $titleMain]);
    }
    public function submit(Request $request)
    {
        $responseCaptcha = $request->input('cf-turnstile-response', '');
        $actionCaptcha = $request->input('form_type', '');
        $resultCaptcha = Func::checkRecaptcha($responseCaptcha);
        $successCaptcha = (!empty($resultCaptcha['success'])) ? $resultCaptcha['success'] : false;
        $testCaptcha = (!empty($resultCaptcha['test'])) ? $resultCaptcha['test'] : false;

        $dataContact = (!empty($request->dataContact)) ? $request->dataContact : null;

        if (($successCaptcha && $actionCaptcha == 'contact') || $testCaptcha == true) {
            foreach ($dataContact as $column => $value) {
                $data[$column] = htmlspecialchars(Func::sanitize($value));
            }
            $data['confirm_status'] = 1;
            $data['status'] = '1';
            $data['type'] = 'lien-he';
            $itemSave = NewslettersModel::create($data);
            if (!empty($itemSave)) {
                $id_insert = $itemSave->id;
                $file = $request->file('file');
                $this->insertImge(NewslettersModel::class, $request, $file, $id_insert, 'file', 'file_attach');

                $arrayEmail = null;
                $subject = (!empty($dataContact['subject'])) ? $dataContact['subject'] : 'Thư liên hệ khách hàng';
                $message = Email::markdown('contact.send', $dataContact);
                $optCompany = json_decode(Func::setting('options'), true);
                $company = Func::setting();
                $file = 'file';

                if (Email::send("admin", $arrayEmail, $subject, $message, $file, $optCompany, $company)) {
                    $arrayEmail = array(
                        "dataEmail" => array(
                            "name" => $dataContact['fullname'],
                            "email" => $dataContact['email']
                        )
                    );

                    Email::send("customer", $arrayEmail, $subject, $message, $file, $optCompany, $company);
                    return transfer('Thông tin liên hệ được gửi thành công.', true, linkReferer());
                } else {
                    return transfer('Thông tin liên hệ được gửi thất bại.', false, linkReferer());
                }
            } else {
                return transfer('Thông tin liên hệ được gửi thất bại.', false, linkReferer());
            }
        } else {
            return transfer('Thông tin liên hệ được gửi thất bại.', false, linkReferer());
        }
    }
}
