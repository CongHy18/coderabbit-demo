<div class="menu-mobile-panel menu-res">
    <div class="menu-mobile-inner">
        <div class="menu-mobile-header">
            <a class="logo-mb" href="">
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
            </a>
            <div class="menu-mobile-search search-inline !max-w-full mt-3">
                <input type="text" id="keyword" placeholder="{{ __('web.timkiem') }}..."
                    onkeypress="doEnter(event,'keyword');" autocomplete="off" />
                <p onclick="onSearch('keyword');">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18"
                        fill="none">
                        <path
                            d="M17.6874 16.1791L14.2273 12.7197C15.2759 11.3472 15.8511 9.68244 15.8513 7.92575C15.8513 5.80876 15.0266 3.81834 13.5291 2.32142C12.0319 0.824503 10.0413 0 7.92364 0C5.8062 0 3.81536 0.824503 2.31813 2.32142C-0.772711 5.41188 -0.772711 10.4401 2.31813 13.5301C3.81536 15.0273 5.8062 15.8518 7.92364 15.8518C9.6807 15.8515 11.3458 15.2765 12.7186 14.2281L16.1787 17.6875C16.3869 17.8958 16.6601 18 16.9331 18C17.2061 18 17.4793 17.8958 17.6874 17.6875C18.1042 17.2711 18.1042 16.5955 17.6874 16.1791ZM3.82683 12.0217C1.56795 9.7633 1.56821 6.08846 3.82683 3.8298C4.9211 2.73602 6.37613 2.1334 7.92364 2.1334C9.4714 2.1334 10.9262 2.73602 12.0204 3.8298C13.1147 4.92384 13.7175 6.37857 13.7175 7.92575C13.7175 9.47319 13.1147 10.9277 12.0204 12.0217C10.9262 13.1157 9.4714 13.7184 7.92364 13.7184C6.37613 13.7184 4.9211 13.1157 3.82683 12.0217Z"
                            fill="#383838" />
                    </svg>
                </p>
            </div>
            <div class="close-menu">
                <svg width="24" height="24" viewBox="0 0 25 24" fill="none">
                    <path
                        d="M4.21263 4.3871L12.0029 12L19.71 4.29289C20.1006 3.90237 20.1006 5.31658 19.71 5.70711L13.4179 12L19.71 18.2929C20.0705 18.6534 20.0982 19.2206 19.7932 19.6129L12.0029 13.415L4.29582 19.7071C3.9053 20.0976 4.68635 20.0976 4.29582 19.7071C3.9053 19.3166 3.9053 18.6834 4.29582 18.2929L10.5879 12L4.29582 5.70711C3.93534 5.34662 3.90761 4.77939 4.21263 4.3871Z"
                        fill="currentColor" />
                </svg>
            </div>
        </div>

        <div class="menu-mobile-content">
            <div class="load-menu"></div>
        </div>

        <div class="menu-mobile-footer">
            <div class="company-info">
                <ul>
                    <li class="w-clear"><i class="fas fa-map-marker-alt"></i><?= $setting['address' . $lang] ?></li>
                    <li class="w-clear"><i class="fas fa-phone-volume"></i><?= $optSetting['phone'] ?></li>
                    <li class="w-clear"><i class="fas fa-envelope"></i><?= $optSetting['email'] ?></li>
                    <li class="w-clear"><i class="fas fa-globe"></i><?= $optSetting['website'] ?></li>
                </ul>
            </div>
        </div>

    </div>
</div>

<div class="menu-mobile-bar menu-res">

    <div class="icon-menu-mobi">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path
                d="M3 17H21C21.5523 17 22 17.4477 22 18C22 18.5128 21.614 18.9355 21.1166 18.9933H3C2.44772 19 2 18.5523 2 18C2 17.4872 2.38604 17.0645 2.88338 17.0067H3ZM3 11H21C21.5523 11 22 11.4477 22 12C22 12.5128 21.6141 12.9333 21.1167 12.9911H3C2.44772 13 2 12.5524 2 12C2 11.4873 2.38594 11.0646 2.88326 11.0067H3ZM3 5H21C21.5523 5 22 5.44772 22 6C22 6.51284 21.614 6.93551 21.1166 6.99327H3C2.44772 7 2 6.55228 2 6C2 5.48716 2.38604 5.06449 2.88338 5.00673H3Z"
                fill="currentColor" />
        </svg>
    </div>

    <a class="logo-mobi" href="" style="max-width:45px">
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
    </a>

    <div class="search-popup search-res">
        <p class="icon-search transition"><i class="fa fa-search"></i></p>
        <div class="search-grid w-clear">
            <p onclick="onSearch('keyword-res');"><i class="fa fa-search"></i></p>
            <input type="text" name="keyword-res" id="keyword-res" placeholder="{{ __('web.nhaptukhoa') }}"
                onkeypress="doEnter(event,'keyword-res');">
        </div>
    </div>

    @if (env('LANG_ENABLED', true))
        <div x-data="{ open: false }" class="relative inline-block text-left">
            <button @click="open = !open" class="flex items-center gap-2 py-0 p-0">
                @if ($lang == 'vi')
                    <img src="assets/images/flags/VI.png" class="w-[28px] !h-[28px] rounded-[50%]" />
                    <span class="text-[14px] uppercase font-medium">VN</span>
                @elseif($lang == 'en')
                    <img src="assets/images/flags/EN.png" class="w-[28px] !h-[28px] rounded-[50%]" />
                    <span class="text-[14px] uppercase font-medium">EN</span>
                @elseif($lang == 'ja')
                    <img src="assets/images/flags/JP.png" class="w-[28px] !h-[28px] rounded-[50%]" />
                    <span class="text-[14px] uppercase font-medium">JP</span>
                @endif

                <svg class="w-4 h-4 ml-1 transition-transform" :class="{ 'rotate-180': open }" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="open" @click.outside="open = false" @keydown.escape.window="open = false" x-transition
                class="absolute right-0 mt-2  w-max md:w-44 bg-white border rounded-bl-md rounded-br-md shadow-lg z-50">

                <!-- VI -->
                <a href="{{ url('langname', ['lang' => 'vi'], ['name' => PeceeRequest()->getLoadedRoute()->getName()]) }}"
                    class="flex items-center gap-2 text-[14px] justify-start py-1 px-3 uppercase hover:bg-gray-100 !text-main {{ $lang == 'vi' ? 'bg-gray-100 font-medium' : '' }}">
                    <img src="assets/images/flags/VI.png" class="w-[15px] !h-[15px] rounded-[50%]" />
                    VN
                </a>

                <!-- EN -->
                <a href="{{ url('langname', ['lang' => 'en'], ['name' => PeceeRequest()->getLoadedRoute()->getName()]) }}"
                    class="flex items-center gap-2 text-[14px] justify-start py-1 px-3 uppercase hover:bg-gray-100 !text-main {{ $lang == 'en' ? 'bg-gray-100 font-medium' : '' }}">
                    <img src="assets/images/flags/EN.png" class="w-[15px] !h-[15px] rounded-[50%]" />
                    EN
                </a>

                <!-- JA -->
                <a href="{{ url('langname', ['lang' => 'ja'], ['name' => PeceeRequest()->getLoadedRoute()->getName()]) }}"
                    class="flex items-center gap-2 text-[14px] justify-start py-1 px-3 uppercase hover:bg-gray-100 !text-main {{ $lang == 'ja' ? 'bg-gray-100 font-medium' : '' }}">
                    <img src="assets/images/flags/JP.png" class="w-[15px] rounded-[50%]" />
                    JP
                </a>
            </div>
        </div>
    @endif




</div>

<div class="menu-backdrop"></div>
