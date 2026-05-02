<header class="header-wrapper">
    <div class="header-top mb-none">
        <div class="wrap-content">
            <div
                class="header-top-flex border-b-[1px] border-main font-medium text-[16px] py-[10px] flex justify-between items-center flex-wrap gap-[15px]">

                <div class="header-top__contact">
                    <a class="text-title font-bold text-[16px] hover:text-main hover:underline cursor-pointer">
                        <i class="fa-regular fa-location-dot"></i>
                        {{ $setting['address' . $lang] ?? '' }}
                    </a>
                </div>

                <div class="header-top__contact">
                    <a href="mailTo:{{ $optSetting['email'] ?? '' }}"
                        class="text-title font-bold text-[16px] hover:text-main hover:underline">
                        <i class="fa-regular fa-envelope"></i>
                        {{ $optSetting['email'] ?? '' }}
                    </a>
                </div>

                <div class="header-top__contact flex items-center leading-[1] gap-[5px]">
                    <i class="fa-regular fa-phone"></i>
                    <a href="tel:{{ $optSetting['hotline'] ?? '' }}"
                        class="text-title font-bold text-[16px] hover:text-main hover:underline">
                        {{ Func::formatPhone($optSetting['hotline'] ?? '') }}
                    </a>
                    <span>-</span>
                    <a href="tel:{{ $optSetting['phone'] ?? '' }}"
                        class="text-title font-bold text-[16px] hover:text-main hover:underline">
                        {{ Func::formatPhone($optSetting['phone'] ?? '') }}
                    </a>
                </div>

                {{--  <div class="header-top-info uppercase w-[50%]">
                    <marquee class="block">{{ $title_header['name' . $lang] }}</marquee>
                </div>

                <div class="header-top-info flex items-center justify-end w-maxcontent ml-auto">
                    @if (env('LANG_ENABLED', true))
                        @if (env('LANG_CONFIG') === 'link')
                            <div x-data="{ open: false }" class="relative inline-block text-left">
                                <button @click="open = !open" class="flex items-center gap-2 py-0">
                                    @if ($lang == 'vi')
                                        <img src="assets/images/flags/VI.png"
                                            class="w-[28px] !h-[28px] rounded-[50%]" />
                                        <span class="text-[16px] uppercase font-medium">Tiếng Việt</span>
                                    @elseif($lang == 'en')
                                        <img src="assets/images/flags/EN.png"
                                            class="w-[28px] !h-[28px] rounded-[50%]" />
                                        <span class="text-[16px] uppercase font-medium">English</span>
                                    @elseif($lang == 'ja')
                                        <img src="assets/images/flags/JP.png" class="w-[28px] h-[28px]" />
                                        <span class="text-[16px] uppercase font-medium">日本語</span>
                                    @endif

                                    <!-- icon -->
                                    <svg class="w-4 h-4 ml-1 transition-transform" :class="{ 'rotate-180': open }"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" @click.outside="open = false" @keydown.escape.window="open = false"
                                    x-transition
                                    class="absolute right-0 mt-2 w-44 bg-white border rounded-xl shadow-lg z-50">
                                    <a href="{{ url('langname', ['lang' => 'vi'], ['name' => PeceeRequest()->getLoadedRoute()->getName()]) }}"
                                        class="flex items-center gap-2 text-[16px] justify-start py-2 px-3 uppercase hover:bg-gray-100 !text-main {{ $lang == 'vi' ? 'bg-gray-100 font-medium' : '' }}">
                                        <img src="assets/images/flags/VI.png"
                                            class="w-[28px] !h-[28px] rounded-[50%]" />
                                        Tiếng Việt
                                    </a>
                                    <a href="{{ url('langname', ['lang' => 'en'], ['name' => PeceeRequest()->getLoadedRoute()->getName()]) }}"
                                        class="flex items-center gap-2 text-[16px] justify-start py-2 px-3 uppercase hover:bg-gray-100 !text-main {{ $lang == 'en' ? 'bg-gray-100 font-medium' : '' }}">
                                        <img src="assets/images/flags/EN.png"
                                            class="w-[28px] !h-[28px] rounded-[50%]" />
                                        English
                                    </a>
                                    <a href="{{ url('langname', ['lang' => 'ja'], ['name' => PeceeRequest()->getLoadedRoute()->getName()]) }}"
                                        class="flex items-center gap-2 text-[16px] justify-start py-2 px-3 uppercase hover:bg-gray-100 !text-main {{ $lang == 'ja' ? 'bg-gray-100 font-medium' : '' }}">
                                        <img src="assets/images/flags/JP.png" class="w-[28px] h-[28px]" />
                                        日本語
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="header-changelang lang-session">
                                <a class="{{ $lang == 'vi' ? 'active' : '' }}"
                                    href="{{ url('langname', ['lang' => 'vi']) }}"><img src="assets/images/flags/VI.png"
                                        alt="VI"></a>
                                <a class="{{ $lang == 'en' ? 'active' : '' }}"
                                    href="{{ url('langname', ['lang' => 'en']) }}"><img
                                        src="assets/images/flags/EN.png" alt="EN"></a>
                                <a class="{{ $lang == 'ja' ? 'active' : '' }}"
                                    href="{{ url('langname', ['lang' => 'ja']) }}"><img
                                        src="assets/images/flags/JP.png" alt="ja"></a>
                            </div>
                        @endif
                    @endif
                </div>  --}}
            </div>
        </div>
    </div>
    <div class="header-bottom mb-none py-[10px]">
        <div class="wrap-content">
            <div class="header-bottom-flex flex justify-between items-center flex-wrap gap-[15px]">
                <div class="header-logo">
                    <a href="{{ url('index.' . $lang) }}" class="peShiner peShiner-logo" data-id="logo">
                        <span class="d-block" style="max-width:{{ $logoPhoto->img->width }}px">
                            @include('component.image', [
                                'class' => '',
                                'w' => $logoPhoto->img->width ?? '',
                                'h' => $logoPhoto->img->height ?? '',
                                'z' => 0,
                                'breakpoints' => [],
                                'is_watermarks' => false,
                                'destination' => 'photo',
                                'image' => $logoPhoto['photo'] ?? '',
                                'alt' => $setting['name' . $lang] ?? '',
                            ])
                        </span>
                    </a>
                </div>

                <div class="header-banner text-center">
                    <div class="header-banner__name leading-[1] mb-[5px] font-heavy text-main md:text-[60px] uppercase">
                        {{ $bannerText['name' . $lang] }}</div>
                    <div class="header-banner__desc font-semi text-main-v2 md:text-[18px] uppercase">
                        {{ $bannerText['desc' . $lang] }}</div>
                </div>

                <div class="header-hotline">
                    <div
                        class="header-hotline__text mb-[10px] font-semi text-[16px] text-white uppercase flex justify-center gap-[6px] items-center px-[18px] py-[7px] bg-main-v2 rounded-br-[16px] rounded-tl-[16px]">
                        <img src="assets/images/set/webp/header/hotline.webp" alt="">
                        <span>{{ __('web.hotro247') }}</span>
                    </div>
                    <a href="tel:{{ $optSetting['hotline'] ?? '' }}"
                        class="font-bold !text-main text-[20px] hover:!text-main-v2 uppercase">
                        HOTLINE: {{ Func::formatPhone($optSetting['hotline'] ?? '') }}
                    </a>
                </div>
                
                @if (env('TRANSLATE_ENABLED', true))
                    <div class="header-translate">
                        @include('component.translate')
                    </div>
                @endif
            </div>
        </div>
    </div>
</header>
