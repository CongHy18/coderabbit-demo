@extends('layout')
@section('content')

    @if (!empty($intro))
        <section class="intro-wrapper relative py-[30px] md:py-[100px] bg-[linear-gradient(180deg,_#F2FFF4,_#FFFBE8)]">
            <div class="wrap-content">
                <div class="section-intro w-full md:w-[1280px] flex flex-col justify-between md:flex-row gap-[20px]">
                    <div class="intro-start w-full md:w-[662px] relative scale-img rounded-[16px]">
                        <img class="w-full" onerror="this.src='assets/images/noimage.png';"
                            src="{{ assets_photo($intro->img->photo->thumb, $intro['photo'] ?? '', '') }}"
                            alt="{{ $intro['name' . $lang] }}" width="{{ $intro->img->photo->width }}"
                            height="{{ $intro->img->photo->height }}">
                    </div>
                    <div class="intro-end w-full md:w-[557px]">
                        <div class="intro-first mb-[10px] md:mb-[30px] relative">
                            <div
                                class="intro-name text-effect text-main text-[24px] md:text-[48px] font-bold mb-[10px] capitalize">
                                {{ $intro['name' . $lang] }}</div>
                            <div
                                class="intro-description text-regular text-[14px] md:text-[16px] leading-[1.7] md:leading-[2] text-split line-clamp-3">
                                {!! Func::decodeHtmlChars($intro['desc' . $lang] ?? '') !!}
                            </div>
                        </div>
                        <a href="{{ $intro['slug' . $lang] ?? '' }}"
                            class="intro-redirect  w-[148px] h-[50px] relative z-2 flex justify-center items-center gap-[6px] text-center border-[1px] border-main rounded-[10px] font-medium text-[17px] capitalize !text-main hover:!text-white hover:bg-main transition-all duration-300">
                            <span>{{ __('web.xemthem') }}</span>
                            <i class="fa-solid fa-caret-right relative top-[2px]"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{--  @if (!empty($productList))
        <section class="product-list-wrapper bg-[linear-gradient(180deg,_#F2FFF4,_#FFFBE8)] py-[30px] md:py-[50px]">
            <div class="wrap-content">
                <div class="title-main">
                    <h2>{{ __('web.sanphamcuayukigroup') }}</h2>
                    <div
                        class="slogan font-regular mt-[10px] text-[16px] text-title leading-[1.5] max-w-[600px] mx-auto text-split line-clamp-2">
                        {{ $slogan['name' . $lang] }}</div>
                </div>
                @foreach ($productList as $vlist)
                    <div class="product-list-block mb-[50px] last:mb-0">
                        <div class="product-list__title relative flex items-center justify-between mb-[25px]">
                            <h3
                                class="mb-0 font-bold text-[18px]  md:text-[24px] text-white uppercase md:bg-[url(../images/set/webp/product/bg-list.webp)] bg-no-repeat bg-cover bg-center pl-[15px] pr-[15px] md:pl-[30px] md:pr-[85px] py-[15px]">
                                {{ $vlist['name' . $lang] }}</h3>
                            <div class="product-list__more">
                                <a class="font-medium text-[18px] !text-main-v2 hover:!text-danger capitalize"
                                    href="{{ $vlist['slug' . $lang] }}">{{ __('web.xemtatca') }}
                                    <i class="fa-solid fa-caret-right relative top-[1px] ml-[5px]"></i>
                                </a>
                            </div>
                        </div>
                        <div class="myPaging">
                            <div class="load-prolist{{ $vlist['id'] }}">
                                <button class="tab" data-url="{{ url('api.' . $lang, ['method' => 'load-my-paging']) }}"
                                    data-format="paging" data-table="product" data-type="san-pham"
                                    data-eshow="load-prolist{{ $vlist['id'] }}" data-perpage="6"
                                    data-list="{{ $vlist['id'] }}" data-cat="0" data-status="noibat"></button>
                                <div class="grid grid-cols-2 gap-[15px] md:grid-cols-3 md:gap-[20px] lg:grid-cols-4">
                                    @for ($i = 0; $i < 4; $i++)
                                        <div class="skeleton-item">
                                            <div class="skeleton-box skeleton-img"></div>
                                            <div class="skeleton-box skeleton-title"></div>
                                            <div class="skeleton-box skeleton-price"></div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if (count($productNew) > 0)
        <section class="product-hot-wrapper py-[30px] md:py-[60px] bg-gray-100">
            <div class="wrap-content">
                <div class="title-main">
                    <h2>Sản phẩm nổi bật</h2>
                </div>
                <div class="myPaging">
                    <div class="load-pronb">
                        <button class="tab d-none" data-url="{{ url('api', ['method' => 'load-my-paging']) }}"
                            data-format="splide" data-table="product" data-type="san-pham" data-eshow="load-pronb"
                            data-perpage="8" data-list="0" data-cat="0" data-status="noibat"></button>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="product-list-tab-wrapper my-[50px]">
        <div class="wrap-content">
            <div class="title-main">
                <h2>{{ __('web.sanphamlist') }}</h2>
            </div>
            <div class="myPaging">
                <div class="category-nav">
                    <div class="splide procategory">
                        <div class="splide__track">
                            <div class="splide__list">
                                @foreach ($productList as $vlist)
                                    <div class="splide__slide">
                                        <button class="category-nav__item tab"
                                            data-url="{{ url('api', ['method' => 'load-my-paging']) }}"
                                            data-format="paging" data-table="product" data-type="san-pham"
                                            data-eshow="load-prolist" data-perpage="4" data-list="{{ $vlist['id'] }}"
                                            data-cat="0" data-status="noibat">{{ $vlist['name' . $lang] }}</button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="load-prolist">
                    <div class="grid grid-cols-2 gap-[15px] md:grid-cols-3 md:gap-[20px] lg:grid-cols-4">
                        @for ($i = 0; $i < 4; $i++)
                            <div class="skeleton-item">
                                <div class="skeleton-box skeleton-img"></div>
                                <div class="skeleton-box skeleton-title"></div>
                                <div class="skeleton-box skeleton-price"></div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </section>  --}}

    @foreach ($productList as $vlist)
        @if ($vlist->getItems->isNotEmpty())
            <section class="product-list-cat-tab-wrapper my-[50px]">
                <div class="wrap-content">
                    <div class="title-main">
                        <h2>{{ $vlist['name' . $lang] }}</h2>
                    </div>
                    <div class="myPaging">
                        <div class="category-nav">
                            <div class="splide procategory">
                                <div class="splide__track">
                                    <div class="splide__list">
                                        @foreach ($vlist->getCategoryCats as $vcat)
                                            <div class="splide__slide">
                                                <button class="category-nav__item tab"
                                                    data-url="{{ url('api', ['method' => 'load-my-paging']) }}"
                                                    data-format="paging" data-table="product" data-type="san-pham"
                                                    data-eshow="load-pro-listcat{{ $vlist['id'] }}" data-perpage="4"
                                                    data-list="{{ $vlist['id'] }}" data-cat="{{ $vcat['id'] }}"
                                                    data-status="noibat">{{ $vcat['name' . $lang] }}</button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="load-pro-listcat{{ $vlist['id'] }}">
                            <div class="grid grid-cols-2 gap-[15px] md:grid-cols-3 md:gap-[20px] lg:grid-cols-4">
                                @for ($i = 0; $i < 4; $i++)
                                    <div class="skeleton-item">
                                        <div class="skeleton-box skeleton-img"></div>
                                        <div class="skeleton-box skeleton-title"></div>
                                        <div class="skeleton-box skeleton-price"></div>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endforeach



    @if (count($albumHome) > 0)
        <section class="album-wrapper py-[30px] md:py-[65px] bg-gray-100">
            <div class="wrap-content">
                @if (device() == 'destop')
                    <div class="section-album album-desktop max-w-[1195px] h-[1005px] mx-auto relative">
                        @foreach ($albumHome->take(6) as $k => $v)
                            @php
                                $sizeMap = [
                                    0 => '445x531x1',
                                    1 => '352x444x1',
                                    2 => '352x331x1',
                                    3 => '445x358x1',
                                    4 => '352x331x1',
                                ];
                                $sizes = $sizeMap[$k] ?? '352x331x1';
                            @endphp
                            <div class="album-item absolute">
                                <a class="album-image relative rounded-[20px] scale-img overflow-hidden d-block mb-0"
                                    href="{{ assets_photo($sizes, $v->photo ?? '', 'thumbs') }}"
                                    rel="album-{{ $v['id'] }}" data-fancybox="album-item{{ $v['id'] }}"
                                    data-src="{{ assets_photo('', $value['photo'], '') }}"
                                    title="{{ $v['name' . $lang] }}">
                                    <img class="w-full" src="{{ assets_photo($sizes, $v->photo ?? '', 'thumbs') }}"
                                        alt="{{ $v->{'name' . $lang} }}">
                                    <div
                                        class="album-expand absolute top-0 left-0 w-full h-full transition flex justify-center items-center">
                                        <i class="fa-solid fa-expand"></i>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                        <div class="group-title-album absolute flex gap-[15px] items-center left-[470px] top-[20px]">
                            <div
                                class="logo-around relative z-2 w-[146px] h-[146px] flex flex-col justify-center items-center">
                                <img src="assets/images/set/webp/album/logo.webp" alt="">
                            </div>
                            <div class="Album-line bg-[#FAB830] w-[4px] h-[131px] rounded-[20px]"></div>
                            <div
                                class="album-title flex flex-col gap-[10px] leading-[1] text-[70px] font-custom text-main uppercase">
                                <span>Không</span>
                                <span>Gian</span>
                            </div>
                        </div>

                    </div>
                @else
                    <div class="section-album album-mobile">
                        @foreach ($albumHome->take(6) as $k => $v)
                            <div class="items-album">
                                <a class="album-image relative scale-img overflow-hidden d-block mb-0"
                                    href="{{ assets_photo('', $value['photo'], '') }}" rel="album-{{ $v['id'] }}"
                                    data-fancybox="album-item{{ $v['id'] }}"
                                    data-src="{{ assets_photo('', $value['photo'], '') }}"
                                    title="{{ $v['name' . $lang] }}">
                                    <img class="w-full" src="{{ assets_photo('250x250x1', $v->photo ?? '', 'thumbs') }}"
                                        alt="{{ $v->{'name' . $lang} }}">
                                    <div
                                        class="album-expand absolute top-0 left-0 w-full h-full transition flex justify-center items-center">
                                        <i class="fa-solid fa-expand"></i>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
                @foreach ($albumHome as $key => $v)
                    <div class="album_gallery d-none hidden">
                        @foreach ($v->getGallery()->get() as $value)
                            <div class="box_ab zoom_hinh">
                                <a data-fancybox="album-item{{ $value['id_parent'] }}"
                                    href="{{ assets_photo('', $value['photo'], '') }}"
                                    title="{{ $value['name' . $lang] }}" class="d-block">
                                    <img class="w-full" onerror="this.src='assets/images/noimage.png';"
                                        src="{{ assets_photo('', $value['photo'], '') }}"
                                        alt="{{ $value['name' . $lang] }}">
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endforeach
                <a href="album-anh"
                    class="album-redirect w-[195px] h-[50px] relative z-2 content-center text-center block bg-gradient text-white  hover:text-main-v2 transition-all duration-300 font-heavy text-[18px] uppercase rounded-[50px]">
                    Xem thêm
                </a>
            </div>
        </section>
    @endif

    @if (count($videonb) > 0 || count($feedback) > 0)
        <section class="feedback-wrapper py-[50px]">
            <div class="wrap-content">
                <div class="flex flex-wrap align-center justify-between">
                    @if (count($videonb) > 0)
                        <div class="col-video w-[600px]">
                            <div class="splide splide-custom" data-type="loop" data-arrows="false" data-autoplay="true"
                                data-interval="3000" data-speed="1000" data-pagination="false" data-per-page="1"
                                data-gap="0" data-per-page-md="1" data-per-page-sm="1" data-gap-md="0" data-gap-sm="0"
                                data-gap-md="0" data-gap-sm="0">
                                <div class="splide__track">
                                    <div class="splide__list">
                                        @foreach ($videonb as $v)
                                            <div class="splide__slide">
                                                @component('component.video', ['video' => $v, 'types' => 'slider'])
                                                @endcomponent
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (count($feedback) > 0)
                        <div class="col-feedback w-[calc(100%-620px)] relative z-2">
                            <div class="title-main">
                                <h2>feedback</h2>
                            </div>
                            <div class="splide splide-custom" data-type="loop" data-arrows="false"
                                data-pagination="false" data-autoplay="false" data-interval="3000" data-speed="1000"
                                data-per-page="1" data-per-page-md="1" data-per-page-sm="1" data-gap="0"
                                data-gap-md="0" data-gap-sm="0">
                                <div class="splide__track">
                                    <div class="splide__list">
                                        @foreach ($feedback as $v)
                                            <div class="splide__slide">
                                                <div class="feedback-item flex justify-between align-center gap-[20px]">
                                                    <div class="feedback-images w-[200px]  relative z-1">
                                                        <span class="bg-white scale-img p-[10px] block">
                                                            @include('component.image', [
                                                                'class' => 'w-100',
                                                                'w' => $v->img->photo->width,
                                                                'h' => $v->img->photo->height,
                                                                'z' => 1,
                                                                'is_watermarks' => false,
                                                                'destination' => 'news',
                                                                'image' => $v['photo'] ?? '',
                                                                'alt' => $v['name' . $lang] ?? '',
                                                            ])
                                                        </span>
                                                    </div>
                                                    <div class="feedback-info flex-1">
                                                        <div
                                                            class="feedback-content mb-[10px] text-split font-regular text-[15px] leading-[2] line-clamp-[4]">
                                                            {{ $v['content' . $lang] }}</div>
                                                        <div class="feedback-text">
                                                            <div
                                                                class="feedback-name font-xbold text-[18px] text-main capitalize">
                                                                {{ $v['name' . $lang] }}</div>
                                                            <div
                                                                class="feedback-desc font-regular text-[15px] text-danger">
                                                                {{ $v['desc' . $lang] }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if (count($blog) > 0)
        <section class="news-wrapper py-[30px] md:py-[60px]">
            <div class="wrap-content">
                <div class="section-news relative">
                    <div class="title-main">
                        <h2>blog chia sẻ</h2>
                    </div>
                    <div class="splide splide-custom" data-type="loop" data-arrows="false" data-autoplay="true"
                        data-interval="3000" data-speed="1000" data-pagination="false" data-per-page="3"
                        data-per-page-md="2" data-per-page-sm="1" data-gap="32" data-gap-md="15" data-gap-sm="10">
                        <div class="splide__track">
                            <div class="splide__list">
                                @foreach ($blog as $v)
                                    <div class="splide__slide">
                                        @include('component.itemNews', ['v' => $v, 'types' => 'news'])
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="newsLetter-wrapper bg-gray-100 py-[30px] md:py-[70px]">
        <div class="wrap-content">
            <div class="title-main">
                <h2>Đăng ký nhận tin</h2>
            </div>
            @include('component.newsLetter')
        </div>
    </section>


@endsection
