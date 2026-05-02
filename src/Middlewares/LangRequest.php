<?php

/******************************************************************************
 * NASANI VIỆT NAM
 * Email: nasani@nasani.vn
 * Website: nasani.vn
 * Version: 2.1 
 * Date 08-04-2026
 * Đây là tài sản của CÔNG TY TNHH CÔNG NGHỆ PHẦN MỀM NASANI. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NASANICORE\Middlewares;

use Pecee\Http\Middleware\IMiddleware;
use Pecee\Http\Request;
use NASANICORE\Models\SlugModel;
use NASANICORE\Core\Support\Facades\Func;

class LangRequest implements IMiddleware
{
    public function handle(Request $request): void
    {
        if (config('app.langconfig') != 'link') return;

        $langArray = config('app.slugs', []);
        if (count($langArray) <= 1) return;

        $defaultLang = config('app.lang_default');
        $menu = explode('.', request()->name ?? '')[0];
        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);

        $refererSlug = '';
        if (linkReferer() != null) {
            $refererSlug = explode('?', basename(linkReferer()))[0];
        }

        $findBySlug = fn($slug) => SlugModel::where(function ($query) use ($slug, $langArray) {
            foreach (array_keys($langArray) as $lang) {
                $query->orWhere('slug' . $lang, $slug);
            }
        })->first();

        /* Đổi lang từ click change-lang */
        if (str_contains($request->getUrl()->getPath(), 'change-lang')) {
            $newLang = $segment2 ?? $defaultLang;
            session()->set('locale', $newLang);

            if ($menu == 'slugweb') {
                $check = $findBySlug($refererSlug);
                $redirect = (!empty($check) && !empty($refererSlug)) ? url('slugweb', ['slug' => $check['slug' . $newLang]]) : url('index.' . $newLang);
            } else {
                $redirect = url($menu . '.' . $newLang);
            }

            response()->redirect($redirect);
            return;
        }

        /* Đổi lang khi truy cập trực tiếp */
        if (array_key_exists($segment1, $langArray)) {
            $locale = $segment1;
        } else {
            $slug = explode('?', basename($request->getUrl()->getPath()))[0];
            $check = $findBySlug($slug);
            $locale = $defaultLang;

            if (!empty($check)) {
                foreach (array_keys($langArray) as $lang) {
                    if ($check['slug' . $lang] == $slug) {
                        $locale = $lang;
                        break;
                    }
                }
            }
        }

        session()->set('locale', $locale);
    }

    // public function handle(Request $request): void
    // {
    //     $langrequestfirst = (config('app.langconfig') == 'link') ? request()->segment(1) : '';
    //     $langrequestsecond = (config('app.langconfig') == 'link') ? request()->segment(2) : '';

    //     $langArray = config('app.slugs', []);
    //     if (count($langArray) > 1) {
    //         $menu = request()->name;

    //         if (!empty($menu)) {
    //             $menu = explode('.', $menu);
    //             $menu =  $menu[0];
    //         }

    //         if (linkReferer() != null) {
    //             $string = explode('/', linkReferer());
    //             $slugcheck = end($string);
    //         } else {
    //             $slugcheck = '';
    //         }

    //         $forceChange = str_contains($request->getUrl()->getPath(), 'change-lang');
    //         if ((!empty($langrequestfirst) && (!empty($langrequestsecond) && $langrequestsecond == 'change-lang') || $forceChange)) {
    //             $langrequest = (config('app.langconfig') == 'link' && session()->get('locale') != config('app.lang_default'))
    //                 ? request()->segment(3)
    //                 : request()->segment(2)
    //                 ?? config('app.lang_default');

    //             $parts = explode('?', $slugcheck);
    //             $slug = $parts[0];
    //             $query = SlugModel::select('*')->where(function ($query) use ($slug, $langArray) {
    //                 foreach (array_keys($langArray) as $lang) {
    //                     $query->orWhere('slug' . $lang, $slug);
    //                 }
    //             });
    //             $check = $query->first();
    //             if (!empty($check) && !empty($slug)) {
    //                 session()->set('locale', $langrequest);
    //                 $newLang = session()->get('locale');
    //                 $slug = $check['slug' . $newLang];
    //                 response()->redirect(url($menu . '.' . $newLang));
    //             } else {
    //                 session()->set('locale', $langrequest);
    //                 $newLang = session()->get('locale');
    //                 response()->redirect(url($menu . '.' . $newLang));
    //             }
    //         } elseif (!empty($langrequestsecond) && $langrequestsecond != 'change-lang') {
    //             $langrequestfirst = !array_key_exists($langrequestfirst, $langArray) ? config('app.lang_default') : $langrequestfirst;
    //             session()->set('locale', $langrequestfirst);
    //         } else {
    //             $langrequestfirst = !array_key_exists($langrequestfirst, $langArray) ? config('app.lang_default') : $langrequestfirst;
    //             session()->set('locale', $langrequestfirst);
    //         }
    //     }
    // }
}
