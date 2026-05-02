<div class="product-item relative">
    <a href="{{ url('slugweb', ['slug' => $product[$sluglang]]) }}" class="scale-img relative block z-[1]">
        <div
            class="product-item__images mb-[10px] md:mb-[20px] rounded-[12px] bg-[linear-gradient(180deg,_#9CC041,_#114C27)] p-[2px] overflow-hidden">
            <span class="bg-white block rounded-[10px] overflow-hidden text-center content-center">
                @include('component.image', [
                    'class' => 'lazy',
                    'w' => 418,
                    'h' => 418,
                    'z' => 2,
                    'is_watermarks' => false,
                    'destination' => 'product',
                    'image' => $product['photo'] ?? '',
                    'alt' => $product['name' . $lang] ?? '',
                ])
            </span>
            {{--  <img class="w-100" src="{{ assets_photo($product->img->photo->thumb, $product['photo'], 'watermarks') }}" alt="{{ $product['name' . $lang] }}" width="{{ $product->img->photo->width }}" height="{{ $product->img->photo->height }}">  --}}
        </div>
        <div class="product-item__info">
            <h3
                class="product-item__name text-split font-medium text-[15px] md:text-[18px] uppercase text-title hover:text-danger line-clamp-[1] mb-[5px] text-center">
                {{ $product['name' . $lang] }}</h3>
            <div class="product-item__price flex items-center justify-center gap-[5px]">
                @if (empty($product['sale_price']))
                    @if (empty($product['regular_price']))
                        <span
                            class="product-item__price--new font-medium text-[15px] md:text-[18px] text-[#924E27] leading-[1.5]">{{ __('web.gia') }}:
                            {{ __('web.lienhe') }}</span>
                    @else
                        <span
                            class="product-item__price--new font-medium text-[15px] md:text-[18px] text-[#924E27] leading-[1.5]">{{ Func::formatMoney($product['regular_price']) }}</span>
                    @endif
                @else
                    <span
                        class="product-item__price--new font-medium text-[15px] md:text-[18px] text-[#924E27] leading-[1.5]">{{ Func::formatMoney($product['sale_price']) }}</span>
                    <span
                        class="product-item__price--old mx-[5px] font-regular line-through text-[13px] text-gray-700 leading-[1.5]">{{ Func::formatMoney($product['regular_price']) }}</span>
                    <span
                        class="product-item__price--per absolute right-[10px] top-[10px] bg-main rounded-[5px] font-medium text-[12px] leading-[1] text-white px-[10px] py-[7px]">-{{ $product['discount'] }}%</span>
                @endif
            </div>
        </div>
        @if (env('CART_ENABLED', false))
            <div class="product-item__cart flex flex-col md:flex-row gap-[10px] mt-[10px]">
                <button
                    class="product-item__btn bg-main font-medium text-white hover:bg-title transition-all duration-300 product-item__btn--addnow w-full md:w-[60%]"
                    class="addcart addnow" data-id="{{ $product['id'] }}"
                    data-action="addnow">{{ __('web.themvaogio') }}</button>
                <button
                    class="product-item__btn bg-main-v2 font-medium text-white hover:bg-title transition-all duration-300 product-item__btn--buynow w-full md:w-[40%]"
                    class="addcart buynow" data-id="{{ $product['id'] }}"
                    data-action="buynow">{{ __('web.muangay') }}</button>
            </div>
        @endif
    </a>
</div>
