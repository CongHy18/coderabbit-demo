<div class="menu">
    <div class="wrap-content">
        <ul class="menu-main menu-desktop">
            <li>
                <a class="{{ $com == 'trang-chu' ? 'active' : '' }}" href="{{ url('index.' . $lang) }}">
                    {{ __('web.trangchu') }}
                </a>
            </li>
            <li>
                <a class="{{ $com == 'gioi-thieu' ? 'active' : '' }}" href="{{ url('intro.' . $lang) }}">
                    {{ __('web.gioithieu') }}
                </a>
            </li>
            <li>
                <a class="{{ $com == 'linh-vuc-hoat-dong' ? 'active' : '' }}" href="{{ url('field.' . $lang) }}">
                    {{ __('web.linhvuchoatdong') }}
                </a>
            </li>
            {{-- PRODUCT --}}
            <li class="menu-category">
                <a class="{{ $com == 'san-pham' ? 'active' : '' }}" href="{{ url('product.' . $lang) }}">
                    {{ __('web.sanpham') }}
                </a>
                {{-- LEVEL 2 --}}
                <div class="menu-lvl menu-lvl-2">
                    <ul>
                        @foreach ($productList as $vlist)
                            <li>
                                <a href="{{ $vlist->slug }}">
                                    {{ $vlist['name' . $lang] }}
                                </a>
                                {{-- LEVEL 3 --}}
                                @if ($vlist->getCategoryCats->isNotEmpty())
                                    <div class="menu-lvl menu-lvl-3">
                                        <ul>
                                            @foreach ($vlist->getCategoryCats as $vcat)
                                                <li>
                                                    <a href="{{ $vcat->slug }}">
                                                        {{ $vcat['name' . $lang] }}
                                                    </a>
                                                    {{-- LEVEL 4 --}}
                                                    @if ($vcat->getCategoryItems->isNotEmpty())
                                                        <div class="menu-lvl menu-lvl-4">
                                                            <ul>
                                                                @foreach ($vcat->getCategoryItems as $vitem)
                                                                    <li>
                                                                        <a href="{{ $vitem->slug }}">
                                                                            {{ $vitem['name' . $lang] }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </li>
            <li>
                <a class="{{ $com == 'du-an' ? 'active' : '' }}" href="{{ url('project.' . $lang) }}">
                    {{ __('web.duan') }}
                </a>
            </li>
            <li>
                <a class="{{ $com == 'tin-tuc' ? 'active' : '' }}" href="{{ url('news.' . $lang) }}">
                    {{ __('web.tintuc') }}
                </a>
            </li>
            <li>
                <a class="{{ $com == 'tuyen-dung' ? 'active' : '' }}" href="{{ url('recruitment.' . $lang) }}">
                    {{ __('web.tuyendung') }}
                </a>
            </li>
            <li>
                <a class="{{ $com == 'lien-he' ? 'active' : '' }}" href="{{ url('contact.' . $lang) }}">
                    {{ __('web.lienhe') }}
                </a>
            </li>
            {{-- SEARCH --}}
            <li class="menu-search md:block hidden">
                <div class="search-popup">
                    <p class="icon-search transition">
                        <i class="fa fa-search"></i>
                    </p>
                    <div class="search-grid w-clear">
                        <p onclick="onSearch('keyword-pc');">
                            <i class="fa fa-search"></i>
                        </p>
                        <input type="text" id="keyword-pc" name="keyword-pc"
                            placeholder="{{ __('web.nhaptukhoa') }}" onkeypress="doEnter(event,'keyword-pc');" />
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>
