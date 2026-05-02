@extends('layout')
@section('content')
    @php
        $index = $rowDetail['id'] . '_' . uniqid(rand(), true);
    @endphp

    <div class="wrap-main">
        <div class="wrap-content">
            <div class="prodetail" x-data='productDetail(`{{ $index }}`)'>
                <div class="prodetail__header flex flex-col md:flex-row gap-[30px] md:gap-[40px] mb-[30px]">
                    <div class="prodetail__gallery w-full md:w-[calc(50%)]" x-ref="progallery_detail">
                        <div class="splide prodetail__thumb">
                            <div class="splide__track">
                                <div class="splide__list">
                                    <div class="splide__slide">
                                        <a class="block" data-fancybox="product_gallery"
                                            data-src="{{ assets_photo($rowDetail->img->photo->thumb, $rowDetail['photo'], 'thumbs') }}"
                                            data-caption="{{ $rowDetail['name' . $lang] }}">
                                            <img onerror="this.src=`{{ thumbs('thumbs/' . $rowDetail->img->photo->thumb . '/assets/images/noimage.png.webp') }}`"
                                                src="{{ assets_photo($rowDetail->img->photo->thumb, $rowDetail['photo'], 'thumbs') }}"
                                                alt="{{ $rowDetail['name' . $lang] }}"
                                                width="{{ $rowDetail->img->photo->width }}"
                                                height="{{ $rowDetail->img->photo->height }}">
                                        </a>
                                    </div>
                                    @if (!empty($rowDetailPhoto->toArray()))
                                        @foreach ($rowDetailPhoto as $gallery)
                                            <div class="splide__slide">
                                                <a class="block" data-fancybox="product_gallery"
                                                    data-src="{{ assets_photo($rowDetail->img->photo->thumb, $gallery['photo'], 'thumbs') }}"
                                                    data-caption="{{ $rowDetail['name' . $lang] }}">
                                                    <img onerror="this.src=`{{ thumbs('thumbs/' . $rowDetail->img->photo->thumb . '/assets/images/noimage.png.webp') }}`"
                                                        src="{{ assets_photo($rowDetail->img->photo->thumb, $gallery['photo'], 'thumbs') }}"
                                                        alt="{{ $rowDetail['name' . $lang] }}"
                                                        width="{{ $rowDetail->img->photo->width }}"
                                                        height="{{ $rowDetail->img->photo->height }}">
                                                </a>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if (!empty($rowDetailPhoto->toArray()))
                            <div class="splide prodetail__nav">
                                <div class="splide__track">
                                    <div class="splide__list">
                                        <div class="splide__slide">
                                            <div class="product_nav_placeholder scale-img">
                                                <img onerror="this.src=`{{ thumbs('thumbs/' . $rowDetail->img->photo->thumb . '/assets/images/noimage.png.webp') }}`"
                                                    src="{{ assets_photo($rowDetail->img->photo->thumb, $rowDetail['photo'], 'thumbs') }}"
                                                    alt="{{ $rowDetail['name' . $lang] }}"
                                                    width="{{ $rowDetail->img->photo->width }}"
                                                    height="{{ $rowDetail->img->photo->height }}">
                                            </div>
                                        </div>
                                        @foreach ($rowDetailPhoto as $gallery)
                                            <div class="splide__slide">
                                                <div class="product_nav_placeholder scale-img">
                                                    <img onerror="this.src=`{{ thumbs('thumbs/' . $rowDetail->img->photo->thumb . '/assets/images/noimage.png.webp') }}`"
                                                        src="{{ assets_photo($rowDetail->img->photo->thumb, $gallery['photo'], 'thumbs') }}"
                                                        alt="{{ $rowDetail['name' . $lang] }}"
                                                        width="{{ $rowDetail->img->photo->width }}"
                                                        height="{{ $rowDetail->img->photo->height }}">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="prodetail__info w-full md:w-[calc(50%)] flex flex-col gap-[10px]">
                        <h2 class="prodetail__title font-bold text-[25px]">{{ $rowDetail['name' . $lang] }}</h2>

                        <ul class="prodetail__option p-0 m-0 list-none flex flex-wrap gap-[10px]">
                            @if ($rowDetail['code'] != '')
                                <li>
                                    <label>{{ __('web.masanpham') }}:</label>
                                    <span>{{ $rowDetail['code'] != '' ? $rowDetail['code'] : __('web.dangcapnhat') }}</span>
                                </li>
                                <li class="line">|</li>
                            @endif
                            <li>
                                <label>{{ __('web.luotxem') }}:</label>
                                <span class="text-main">{{ $rowDetail['view'] }}</span>
                            </li>
                        </ul>

                        <div class="prodetail__price flex items-center gap-[10px]" x-cloak>
                            <span class="prodetail__price-new font-bold text-[20px] md:text-[25px] text-main"
                                x-text="(sale_price > 0) ? formatVND(sale_price.toString()) : (regular_price > 0 ? formatVND(regular_price.toString()) : `{{ __('web.lienhe') }}`)"></span>
                            <span class="prodetail__price-old line-through text-[#888]" x-show="sale_price > 0"
                                x-text="formatVND(regular_price.toString())"></span>
                            <span class="prodetail__price-discount" x-show="sale_price > 0"
                                x-text="`- `+Math.round(((regular_price-sale_price)/regular_price)*100)+`%`"></span>
                        </div>

                        @if (env('CART_ENABLED', true))
                            @foreach ($listProperties as $attr)
                                @php
                                    $group_id = $attr[0]['id'];
                                @endphp
                                <div class="prodetail__attribute" x-cloak>
                                    <label class="prodetail__attribute-label">{{ $attr[0]['name' . $lang] }}:</label>

                                    <div class="prodetail__attribute-list">
                                        @foreach ($attr[1] as $v)
                                            <button type="button" class="prodetail__attribute-btn"
                                                :class="(selected_properties[{{ $group_id }}] == {{ $v['id'] }}) ?
                                                'active' : ''"
                                                @click="updateAttribute({{ $group_id }}, {{ $v['id'] }})">
                                                <span>{{ $v['name' . $lang] }}</span>
                                                <span class="prodetail__attribute-check">
                                                    <svg width="12px" height="12px" viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M8.5 16.5858L4.70711 12.7929C4.31658 12.4024 3.68342 12.4024 3.29289 12.7929C2.90237 13.1834 2.90237 13.8166 3.29289 14.2071L7.79289 18.7071C8.18342 19.0976 8.81658 19.0976 9.20711 18.7071L20.2071 7.70711C20.5976 7.31658 20.5976 6.68342 20.2071 6.29289C19.8166 5.90237 19.1834 5.90237 18.7929 6.29289L8.5 16.5858Z"
                                                            fill="currentColor"></path>
                                                    </svg>
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach

                            <div class="prodetail__qty-group flex items-center">
                                <label class="mr-[15px]">{{ __('web.soluong') }}:</label>
                                <div
                                    class="prodetail__qty-control flex items-center gap-[5px] overflow-hidden rounded-[5px] border-1 border-[#dadada]">
                                    <span
                                        class="prodetail__qty-btn w-[35px] h-[35px] flex items-center justify-center cursor-pointer bg-[#f3f3f3] transition duration-200 hover:bg-gray-200"
                                        @click="updateSoluong(-1)">
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3.75 12H20.25" stroke="black" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                    <input x-model="quantity" name="quantity" type="number" x-ref="quantity"
                                        class="prodetail__qty-input w-[60px] h-[35px] border-0 border-x border-[#dadada] text-center outline-none appearance-none"
                                        value="1">
                                    <span
                                        class="prodetail__qty-btn w-[35px] h-[35px] flex items-center justify-center cursor-pointer bg-[#f3f3f3] transition duration-200 hover:bg-gray-200"
                                        @click="updateSoluong(1)">
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M11.8834 3.00673L12 3C12.5128 3 12.9355 3.38604 12.9933 3.88338L13 4V11H20C20.5128 11 20.9355 11.386 20.9933 11.8834L21 12C21 12.5128 20.614 12.9355 20.1166 12.9933L20 13H13V20C13 20.5128 12.614 20.9355 12.1166 20.9933L12 21C11.4872 21 11.0645 20.614 11.0067 20.1166L11 20V13H4C3.48716 13 3.06449 12.614 3.00673 12.1166L3 12C3 11.4872 3.38604 11.0645 3.88338 11.0067L4 11H11V4C11 3.48716 11.386 3.06449 11.8834 3.00673L12 3L11.8834 3.00673Z"
                                                fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        @endif

                        <div class="prodetail__desc content-main">{!! Func::decodeHtmlChars($rowDetail['desc' . $lang]) !!}</div>

                        <div class="prodetail__actions grid grid-cols-1 md:grid-cols-2 gap-[10px]">
                            @if (env('CART_ENABLED', true))
                                <button
                                    class="prodetail__btn  prodetail__btn--add px-[10px] py-[5px] flex items-center justify-center gap-[10px]   border border-[#333] rounded text-[15px)] transition-all duration-300 no-underline h-[45px] cursor-pointer"
                                    @click="addToCart('addnow')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <path
                                            d="M20.1651 18.3247L18.7056 8.74805C18.5274 7.65332 17.5933 6.85864 16.4839 6.85864H15.9151V5.83301C15.9151 3.70093 14.1807 1.96655 12.0484 1.96655C9.9163 1.96655 8.18168 3.70093 8.18168 5.83301V6.85864H7.38431C6.27518 6.85864 5.34061 7.65332 5.16141 8.75537L3.70389 18.3169C3.55033 19.2598 3.81693 20.2183 4.43583 20.9458C5.05472 21.6738 5.95756 22.0913 6.91312 22.0913H16.9551C17.9107 22.0913 18.8135 21.6738 19.4322 20.9463C20.0508 20.2183 20.3179 19.2598 20.1651 18.3247ZM9.68168 5.83301C9.68168 4.52808 10.7434 3.46655 12.0484 3.46655C13.3536 3.46655 14.4151 4.52808 14.4151 5.83301V6.85864H9.68168V5.83301ZM18.2896 19.9746C17.9561 20.3667 17.4698 20.5913 16.9551 20.5913H6.91312C6.39847 20.5913 5.9119 20.3662 5.57865 19.9741C5.2454 19.5825 5.1016 19.0659 5.18558 18.5503L6.6431 8.98877C6.70243 8.62378 7.0142 8.35864 7.38431 8.35864H16.4839C16.854 8.35864 17.1656 8.62378 17.2242 8.98145L18.6836 18.5581C18.7666 19.0664 18.6226 19.5825 18.2896 19.9746Z"
                                            fill="currentColor" />
                                    </svg>
                                    <span class="prodetail__btn-text">{{ __('web.themvaogio') }}</span>
                                </button>
                                <button
                                    class="prodetail__btn prodetail__btn--buy flex items-center justify-center gap-[10px] px-[10px] py-[5px]  border border-[#333] rounded text-[15px)] transition-all duration-300 no-underline h-[45px] cursor-pointer"
                                    @click="addToCart('buynow')">
                                    <svg fill="currentColor" width="24" height="24" viewBox="0 0 902.86 902.86"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M671.504,577.829l110.485-432.609H902.86v-68H729.174L703.128,179.2L0,178.697l74.753,399.129h596.751V577.829z M685.766,247.188l-67.077,262.64H131.199L81.928,246.756L685.766,247.188z" />
                                        <path
                                            d="M578.418,825.641c59.961,0,108.743-48.783,108.743-108.744s-48.782-108.742-108.743-108.742H168.717c-59.961,0-108.744,48.781-108.744,108.742s48.782,108.744,108.744,108.744c59.962,0,108.743-48.783,108.743-108.744c0-14.4-2.821-28.152-7.927-40.742h208.069c-5.107,12.59-7.928,26.342-7.928,40.742C469.675,776.858,518.457,825.641,578.418,825.641z M209.46,716.897c0,22.467-18.277,40.744-40.743,40.744c-22.466,0-40.744-18.277-40.744-40.744c0-22.465,18.277-40.742,40.744-40.742C191.183,676.155,209.46,694.432,209.46,716.897z M619.162,716.897c0,22.467-18.277,40.744-40.743,40.744s-40.743-18.277-40.743-40.744c0-22.465,18.277-40.742,40.743-40.742S619.162,694.432,619.162,716.897z" />
                                    </svg>
                                    <span class="prodetail__btn-text">{{ __('web.muangay') }}</span>
                                </button>
                            @endif

                            <a class="prodetail__btn text-white flex items-center justify-center gap-[10px] px-[10px] py-[5px] border border-main bg-main rounded text-[15px] transition-all duration-300 no-underline h-[45px] cursor-pointer prodetail__btn--hotline"
                                href="tel:{{ preg_replace('/[^0-9]/', '', $optSetting['hotline']) }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="20"
                                    viewBox="0 0 21 20" fill="none">
                                    <g clip-path="url(#clip0_30_216)">
                                        <path
                                            d="M15.872 13.2304C15.2186 12.5853 14.4029 12.5853 13.7537 13.2304C13.2584 13.7215 12.7632 14.2126 12.2762 14.712C12.1431 14.8493 12.0307 14.8785 11.8684 14.7869C11.5479 14.6121 11.2066 14.4706 10.8987 14.2792C9.46285 13.3761 8.26008 12.2149 7.19466 10.9081C6.66611 10.2589 6.19583 9.56384 5.86704 8.78142C5.80045 8.62327 5.81294 8.51923 5.94195 8.39021C6.43721 7.9116 6.91998 7.42051 7.40691 6.92942C8.08529 6.24688 8.08529 5.44781 7.40275 4.76111C7.0157 4.3699 6.62865 3.98702 6.2416 3.59581C5.84207 3.19627 5.4467 2.79258 5.043 2.3972C4.3896 1.76045 3.57388 1.76045 2.92464 2.40137C2.42522 2.89246 1.94662 3.39604 1.43887 3.87881C0.96859 4.32412 0.731367 4.86932 0.681425 5.50608C0.602351 6.54237 0.856221 7.52039 1.21414 8.47345C1.94662 10.4461 3.06198 12.1983 4.41457 13.8047C6.24161 15.9772 8.42239 17.696 10.9736 18.9362C12.1222 19.4939 13.3125 19.9226 14.6068 19.9933C15.4975 20.0433 16.2716 19.8185 16.8917 19.1235C17.3162 18.6491 17.7948 18.2162 18.2443 17.7626C18.9102 17.0884 18.9143 16.2727 18.2526 15.6068C17.4618 14.8119 16.6669 14.0211 15.872 13.2304ZM14.8906 9.15834C15.0238 9.56725 15.4206 9.8548 15.8445 9.78243C16.2688 9.70998 16.5584 9.30532 16.4385 8.89191C16.1165 7.78217 15.5208 6.77714 14.6942 5.94723C13.8108 5.06377 12.7342 4.45005 11.5467 4.14594C11.1295 4.03911 10.7337 4.34095 10.6739 4.76741C10.6142 5.19383 10.9139 5.58226 11.3272 5.70286C12.1796 5.95155 12.9538 6.40838 13.5955 7.05011C14.193 7.64757 14.6327 8.36638 14.8906 9.15834ZM17.4785 3.23789C15.8907 1.65006 13.9256 0.586319 11.7538 0.133369C11.3324 0.0454841 10.9377 0.345435 10.8779 0.771732C10.8181 1.19825 11.1164 1.58934 11.537 1.68204C13.3722 2.08652 15.0335 2.9982 16.3798 4.34077C17.6475 5.60846 18.5347 7.16781 18.9696 8.88602C19.0751 9.30266 19.4741 9.58846 19.8977 9.51613C20.3221 9.44368 20.6097 9.03969 20.5081 8.6214C20.0132 6.58441 18.975 4.73807 17.4785 3.23789Z"
                                            fill="currentColor" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_30_216">
                                            <rect width="20" height="20" fill="white"
                                                transform="translate(0.666626)" />
                                        </clipPath>
                                    </defs>
                                </svg>
                                <span class="prodetail__btn-text">{{ __('web.tuvan') }}:
                                    {{ $optSetting['hotline'] }}</span>
                            </a>

                            <a class="prodetail__btn text-white flex items-center justify-center gap-[10px] px-[10px] py-[5px] border border-[#0068ff] bg-[#0068ff] rounded text-[15px] transition-all duration-300 no-underline h-[45px] cursor-pointer prodetail__btn--zalo"
                                href="https://zalo.me/{{ preg_replace('/[^0-9]/', '', $optSetting['zalo']) }}"
                                target="_blank">
                                <div style="max-width: 35px;">
                                    <img src="assets/images/custom/zalo.png" alt="" style="width:100%">
                                </div>
                                <div>
                                    <span class="prodetail__btn-text">Zalo</span>
                                </div>
                            </a>
                        </div>

                        <div
                            class="prodetail__social flex items-center gap-[10px] rounded-[5px] shadow-card px-[10px] py-[15px]">
                            <div class="prodetail__social-title flex items-center gap-[10px] white-space-nowrap">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-share" viewBox="0 0 16 16">
                                    <path
                                        d="M13.5 1a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M11 2.5a2.5 2.5 0 1 1 .603 1.628l-6.718 3.12a2.499 2.499 0 0 1 0 1.504l6.718 3.12a2.5 2.5 0 1 1-.488.876l-6.718-3.12a2.5 2.5 0 1 1 0-3.256l6.718-3.12A2.5 2.5 0 0 1 11 2.5m-8.5 4a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3m11 5.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3">
                                    </path>
                                </svg>
                                {{ __('web.chiase') }}
                            </div>
                            @include('component.share')
                        </div>
                    </div>
                </div>

                <div class="prodetail__tabs">
                    <div x-data="{ tab: 'tab1' }" @showts.window="tab = $event.detail.type">
                        <ul class="prodetail__tab-header">
                            <li :class="{ 'active': tab == 'tab1' }" @click="tab = 'tab1'">{{ __('web.thongtinchitiet') }}
                            </li>
                            {{-- <li :class="{ 'active': tab == 'tab2' }" @click="tab = 'tab2'">{{ __('web.binhluan') }}</li> --}}
                        </ul>
                        <div x-cloak x-show="tab == 'tab1'" class="prodetail__tab-body active">
                            <div class="content-main">{!! Func::insertKeywordLinks(Func::decodeHtmlChars($rowDetail['content' . $lang]), $keyw) !!}</div>
                        </div>
                    </div>
                </div>

                @if ($product->count() > 0)
                    <div class="prodetail__related">
                        <div class="prodetail__related-title">
                            <h2>{{ __('web.cothebanquantam') }}</h2>
                        </div>
                        <div class="grid grid-cols-2 gap-[30px_15px] md:grid-cols-3 lg:grid-cols-3 lg:gap-[40px_20px]">
                            @foreach ($product as $v)
                                @include('component.itemProduct', ['product' => $v])
                            @endforeach
                        </div>
                        {!! $product->appends(request()->query())->onEachSide(0)->links() !!}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        window['prodetail'] ??= {};
        window['prodetail']['{{ $index }}'] = {!! json_encode($rowDetail->only(['id', 'regular_price', 'sale_price'])) !!};
        window['prodetail_attribute'] ??= {};
        window['prodetail_attribute']['{{ $index }}'] = {
            @foreach ($listProperties as $attr)
                @if (isset($attr[1]) && count($attr[1]) > 0)
                    {{ $attr[0]['id'] }}: {{ $attr[1][0]['id'] }},
                @endif
            @endforeach
        };
    </script>
@endpush
