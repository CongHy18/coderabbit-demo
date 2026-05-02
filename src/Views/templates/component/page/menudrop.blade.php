<div class="col-category mb-none">
    <div class="menu-head-left position-relative" 
        x-data="{ open: true }" x-init="const menu = document.querySelector('.menu');
        const menuDetail = document.querySelector('.menu-detail');
        const checkMenu = () => {
            const hasFixed = menu?.classList.contains('fixed');
            const isDetail = !!menuDetail;
            if (isDetail) {open = false;return;}open = !hasFixed;
        };
        checkMenu();
        const observer = new MutationObserver(checkMenu);
            if (menu) {observer.observe(menu, { attributes: true, attributeFilter: ['class'] });}" 
                @mouseenter="open = true;"
                @mouseleave="
                const menuEl = document.querySelector('.menu');
                const isDetail = document.querySelector('.menu-detail');
            if (isDetail || menuEl?.classList.contains('fixed')) {
                open = false;
            }"
    >


        <span class="title-menu text-uppercase justify-content-center d-flex align-items-center">
            <i class="me-2"><img src="assets/images/set/webp/bar.png" alt=""></i>
            Danh mục sản phẩm
        </span>
        <div class="menu-product-list" x-cloak>
            <ul class="list-unstyled" x-show="open" x-transition>
                @foreach ($productListMenu ?? [] as $vlist)
                    <li x-data="{ open: false, hovered: false }" @mouseover="open = true" @mouseleave="open = false">
                        <a class="transition title-list clr-text:title clr-hover:hover bg-clr:white"
                            :class="{ 'active-title': hovered }"
                            href="{{ url('slugweb', ['slug' => $vlist['slug' . $lang]]) }}"
                            title="{!! $vlist['name' . $lang] !!}">
                            <i class="me-2">
                                <img onerror="this.src='assets/images/noimage.png';"
                                    src="{{ assets_photo('product', '16x16x3', $vlist->icon ?? '', 'thumbs') }}"
                                    alt="{{ $setting['name' . $lang] }}">
                            </i>
                            {{ $vlist['name' . $lang] }}

                            @if ($vlist->getCategoryCats->isNotEmpty())
                                <span class="icon-down">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </span>
                            @endif
                        </a>

                        @if ($vlist->getCategoryCats->isNotEmpty())
                            <ul x-show="open" x-transition class="ul-category">
                                <div class="row">
                                    @foreach ($vlist->getCategoryCats ?? [] as $vcat)
                                        <div class="col-md-3 mb-3">
                                            <li @mouseover="hovered = true" @mouseleave="hovered = false">
                                                <a class="transition title-cat p-0 fml:bold fsz:16 text-capitalize clr-text:title clr-hover:main-v2"
                                                    href="{{ url('slugweb', ['slug' => $vcat['slug' . $lang]]) }}"
                                                    title="{!! $vcat['name' . $lang] !!}">
                                                    {!! $vcat['name' . $lang] !!}
                                                </a>
                                                <ul class="position-unset p-0 m-0">
                                                    @foreach ($vcat->getCategoryItems ?? [] as $vitem)
                                                        <li>
                                                            <a class="transition title-item m-0 fml:regular fsz:14 p:5"
                                                                href="{{ url('slugweb', ['slug' => $vitem['slug' . $lang]]) }}"
                                                                title="{!! $vitem['name' . $lang] !!}">
                                                                {!! $vitem['name' . $lang] !!}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        </div>
                                    @endforeach
                                </div>
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>



<style>
    .wrap-slider {
        position: relative;
        z-index: 9;
    }

    .col-category {
        width: 295px;
        border-radius: 10px;
        margin-bottom: -5px
    }



    .menu-head-left {
        position: relative;
    }

    .title-menu {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--color-white);
        font-size: 16px;
        padding: 15px;
        font-family: var(--font-bold);
        cursor: pointer;
        line-height: normal;
        display: block;
        background: var(--color-main-v2);
        border-radius: 10px 10px 0 0;
    }

    .menu-product-list {
        position: absolute;
        z-index: 99;
        top: 100%;
        width: 100%;
        border-radius: 10px;
        background: var(--color-white);
        box-shadow: 0 0 10px 0 rgba(18, 68, 137, 0.18);
    }

    .menu-product-list ul {
        padding: 0 15px;
        margin-bottom: 0px;
        max-height: 410px;
        min-height: 410px;
        overflow-y: auto;
    }

    .menu-product-list .ul-category {
        position: absolute;
        width: 1010px;
        padding: 20px;
        background: var(--color-white);
        left: 100%;
        top: 0px;
        box-shadow: 0 0 10px 0 rgba(18, 68, 137, 0.18);
        gap: 10px;
        height: 100%;
        overflow-x: hidden;
    }

    .menu-product-list ul ul ul {
        position: relative;
        left: 0px;
        top: 0px;
        width: 100%;
        border: none;
        display: block;
        height: auto;
        max-height: auto !important;
        min-height: auto !important;
    }

    .menu-product-list ul li a {
        font-family: var(--font-regular);
        text-transform: capitalize;
        position: relative;
        display: flex;
        align-items: center;
        font-size: 15px;
        padding: 0 0 15px 0;
        border-bottom: 1px dashed #AFAFAF;
        margin-top: 13px;
    }

    .menu-product-list ul li a .icon-down {
        position: absolute;
        right: 10px;
        top: 0;
    }

    .menu-product-list ul ul li a span {
        position: absolute;
        right: 10px;
        font-size: 13px;
        font-family: var(--font-medium);
        text-transform: capitalize !important;
        color: var(--color-main);
    }

    .menu-product-list ul ul li a span:hover {
        color: var(--color-main);
    }

    .menu-product-list ul li a:hover {
        color: var(--color-main-v2) !important;
    }


    .title-list i {
        max-width: 25px;
    }

    .menu-product-list ul ul li a {
        border-bottom: none;
        color: var(--color-title) !important;
    }



    .active-title {
        color: var(--color-main-v2) !important;
    }

    {{--  .active-title img {
        filter: brightness(0) saturate(100%) invert(52%) sepia(28%) saturate(7107%) hue-rotate(349deg) brightness(99%) contrast(97%) !important;
    }  --}} .position-unset {
        position: unset !important;
    }
</style>
