@if (($rowDetailPhoto->isNotEmpty()) && count($rowDetailPhoto) > 0)
<div class="overflow-hidden product-img-detail">
    <a id="Zoom-1" class="MagicZoom"
        data-options="zoomMode: true; hint: off; rightClick: true; selectorTrigger: click; expandCaption: false; history: false;"
        href="{{ assets_photo('product', '', $rowDetailPhoto[0]['photo']) }}" title="{{ $rowDetailPhoto[0]['name'.$lang] }}">
            @component('component.image', [
                'class' => 'lazy w-100 img_fly',
                'sizes' => '540x540x1',
                'breakpoints' => [
                    991 => 540,
                ],
                'is_watermarks' => true,
                'destination' => 'product',
                'image' => $rowDetailPhoto[0]['photo'] ?? '',
                'alt' => $rowDetailPhoto[0]['name' . $lang] ?? '',
            ])
            @endcomponent
    </a>
</div>
<div class="album-product my-2 mt-2">
    <div class="swiper swiper-auto pb-0" data-swiper="slidesPerView:5|spaceBetween:5|breakpoints:{370: {slidesPerView:5,spaceBetween:5},575: {slidesPerView:5,spaceBetween:5},768: {slidesPerView:5,spaceBetween:5},992: {slidesPerView:5,spaceBetween:5}}|autoplay:{delay: 5000,pauseOnMouseEnter:true,disableOnInteraction:false}|speed:1000|allowTouchMove: false|navigation:{nextEl:'.-next',prevEl:'.-prev'}|">
        <div
            class="swiper-wrapper row row-product row-cols-3 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 flex-nowrap gutter-x-5">
            @foreach ($rowDetailPhoto as $v)
            <a class="swiper-slide col thumb-pro-detail border-[1px]" data-zoom-id="Zoom-1"
                href="{{ assets_photo('product', '', $v['photo']) }}"
                title="{{ $v['name'.$lang] }}"
                data-image="{{ assets_photo('product', '540x540x1', $v['photo'], 'watermarks') }}">
                    @component('component.image', [
                        'class' => 'lazy w-100 img_fly',
                        'sizes' => '540x540x1',
                        'breakpoints' => [
                            991 => 540,
                        ],
                        'is_watermarks' => true,
                        'destination' => 'product',
                        'image' => $v['photo'] ?? '',
                        'alt' => $v['name' . $lang] ?? '',
                    ])
                    @endcomponent
                </a>
            @endforeach
        </div>
        <div class="swiper-pagination -pagination"></div>
        <div class="swiper-button-prev -prev"></div>
        <div class="swiper-button-next -next"></div>
    </div>
</div>
@else
    <div class="overflow-hidden product-img-detail">
        <a id="Zoom-1" class="MagicZoom"
            data-options="zoomMode: true; hint: off; rightClick: true; selectorTrigger: click; expandCaption: false; history: false;"
            href="{{ assets_photo('product', '', $rowDetail['photo']) }}" title="{{ $rowDetail['name'.$lang] }}">
                @component('component.image', [
                    'class' => 'lazy w-100 img_fly',
                    'sizes' => '540x540x1',
                    'breakpoints' => [
                        991 => 540,
                    ],
                    'is_watermarks' => true,
                    'destination' => 'product',
                    'image' => $rowDetail['photo'] ?? '',
                    'alt' => $rowDetail['name' . $lang] ?? '',
                ])
                @endcomponent
        </a>
    </div>
    <div class="album-product my-2 mt-2">
        <div class="swiper swiper-auto pb-0" data-swiper="slidesPerView:5|spaceBetween:5|breakpoints:{370: {slidesPerView:5,spaceBetween:5},575: {slidesPerView:5,spaceBetween:5},768: {slidesPerView:5,spaceBetween:5},992: {slidesPerView:5,spaceBetween:5}}|autoplay:{delay: 5000,pauseOnMouseEnter:true,disableOnInteraction:false}|speed:1000|allowTouchMove: false|navigation:{nextEl:'.-next',prevEl:'.-prev'}|">
            <div
                class="swiper-wrapper row row-product row-cols-3 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 flex-nowrap gutter-x-5">
                <a class="swiper-slide col thumb-pro-detail border-[1px]" data-zoom-id="Zoom-1"
                    href="{{ assets_photo('product', '', $rowDetail['photo']) }}"
                    title="{{ $rowDetail['name'.$lang] }}"
                    data-image="{{ assets_photo('product', '540x540x1', $rowDetail['photo'], 'watermarks') }}">
                        @component('component.image', [
                            'class' => 'lazy w-100 img_fly',
                            'sizes' => '540x540x1',
                            'breakpoints' => [
                                551 => 540,
                            ],
                            'is_watermarks' => true,
                            'destination' => 'product',
                            'image' => $rowDetail['photo'] ?? '',
                            'alt' => $rowDetail['name' . $lang] ?? '',
                        ])
                        @endcomponent
                    </a>
            </div>
            <div class="swiper-pagination -pagination"></div>
            <div class="swiper-button-prev -prev"></div>
            <div class="swiper-button-next -next"></div>
        </div>
    </div>
@endif

<script>
   NN_FRAMEWORK.Swiper();
</script>
