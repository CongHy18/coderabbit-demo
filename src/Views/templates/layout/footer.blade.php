<footer class="footer-wrapper {{ $com !== 'trang-chu' ? 'footer-detail mt-0' : '' }}">
    <div class="footer-article py-[30px] md:py-[70px] bg-[linear-gradient(180deg,_#6F9B39,_#20582A)]">
        <div class="wrap-content">
            <div class="flex justify-between flex-wrap gap-[30px] md:gap-[0]">
                <div class="footer-news w-full md:w-[200px]">
                    <a href="{{ url('index.' . $lang) }}" class="p-0 block mb-[10px] logo-footer" data-id="logo">
                        <span class="d-block mx-auto" style="max-width:{{ $logoPhotoFooter->img->width }}px;">
                            @include('component.image', [
                                'class' => '',
                                'w' => $logoPhotoFooter->img->width ?? '',
                                'h' => $logoPhotoFooter->img->height ?? '',
                                'z' => 0,
                                'breakpoints' => [],
                                'is_watermarks' => false,
                                'destination' => 'photo',
                                'image' => $logoPhotoFooter['photo'] ?? '',
                                'alt' => $setting['name' . $lang] ?? '',
                            ])
                        </span>
                    </a>
                    <div class="name-logo-footer font-bold text-white text-[32px] uppercase text-center">
                        {{ $setting['name' . $lang] }}</div>
                </div>

                <div class="footer-news w-full md:w-[350px]">
                    <h3
                        class="footer-title relative font-bold !text-[20px] !leading-[1.5] text-white uppercase mb-[20px]">
                        {{ $footer['name' . $lang] ?? '' }}</h3>
                    <div class="footer-info text-white">{!! Func::decodeHtmlChars($footer['content' . $lang] ?? '') !!}</div>
                    <div
                        class="social social-footer flex justify-start md:justify-start flex items-end content-center gap-[15px]">
                        @foreach ($socialFooter as $v)
                            <a href="{{ $v->link }}"
                                class="w-[44px] h-[44px] bg-white flex justify-center items-center content-center rounded-[12px]"
                                target="_blank">
                                <img src="{{ assets_photo($v->photo, $v['photo'] ?? '') }}"
                                    alt="{{ $v['name' . $lang] }}">
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="footer-news w-full md:w-[235px]">
                    <h3 class="footer-title font-semi !text-[16px] !leading-[1.5] text-white uppercase mb-[15px]">
                        {{ __('web.chinhsach') }}</h3>
                    <ul class="footer-ul p-0 m-0 list-none flex flex-col gap-[10px]">
                        @foreach ($policy as $v)
                            <li>
                                <a class="font-medium text-[16px] text-white hover:text-[#fd0] hover:!underline transition-all duration-300"
                                    href="{{ url('slugweb', ['slug' => $v['slug' . $lang]]) }}">{{ $v['name' . $lang] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="footer-news w-full md:w-[300px]">
                    @include('component.fanpage', ['fanpage' => $optSetting['fanpage']])
                </div>
            </div>
        </div>
    </div>

    <div class="footer-powered py-[20px] bg-[#114C27]">
        <div class="wrap-content">
            <div class="footer-copyright text-center font-regular text-[15px] text-white">Copyright © 2026 <span
                    class="uppercase"><?= $setting['name' . $lang] ?></span>. Designed by <span
                    class="uppercase">Nasani.vn</span></div>
        </div>
    </div>
</footer>

<div id="footer-map">
    {!! Func::decodeHtmlChars($optSetting['coords_iframe'] ?? '') !!}
</div>


<div class="statistic hidden">
    <span>{{ __('web.dangonline') }}: {{ Statistic::getOnline() }}</span>
    <span>{{ __('web.trongngay') }}: {{ Statistic::getTodayRecord() }}</span>
    <span>{{ __('web.trongtuan') }}: {{ Statistic::getWeekRecord() }}</span>
    <span>{{ __('web.trongthang') }}: {{ Statistic::getMonthRecord() }}</span>
    <span>{{ __('web.tong') }}: {{ Statistic::getTotalRecord() }}</span>
</div>
