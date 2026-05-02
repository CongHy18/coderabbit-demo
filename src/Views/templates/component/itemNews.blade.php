@if ($types === 'news')
    <div class="news-items overflow-hidden rounded-[12px] bg-white p-[8px] border-b-[4px] border-[#9CC041] shadow-md transition-all duration-300 hover:shadow-lg">
        <a href="{{ $v[$sluglang] }}" class="block">
            <div class="news-images rounded-[8px] mb-[5px] scale-img transition-all duration-300">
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
            </div>
            <div class="news-info p-[15px]">
                <h3 class="news-name font-medium !text-[15px] md:!text-[18px] mb-[5px] !leading-[1.5] capitalize text-title hover:text-main text-split line-clamp-[2]">
                    {{ $v['name' . $lang] }}</h3>
                <div
                    class="news-desc font-regular text-[13px] md:text-[15px] text-gray-600 leading-[1.5] text-title text-split line-clamp-[2] mb-[10px]">
                    {{ $v['desc' . $lang] }}</div>
                <a href="{{ $v[$sluglang] }}"
                    class="news-redirect font-regular text-[16px] !text-main hover:!text-danger transition-all duration-300 flex align-end gap-[5px]">
                    <span>{{ __('web.docthem') }}</span>
                    <i class="fa-solid fa-arrow-right content-center"></i>
                </a>
            </div>
        </a>
    </div>
@elseif ($types === 'service')
    <div class="service-items">
        <a href="{{ $v[$sluglang] }}" class="block">
            <div class="news-images scale-img transition-all duration-300 overflow-hidden rounded-[10px] mb-[10px]">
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
            </div>
            <div class="service-info">
                <h3 class="service-name font-bold text-[20px] mb-[10px] text-title hover:text-main capitalize">
                    {{ $v['name' . $lang] }}</h3>
                <div
                    class="service-desc font-regular text-[14px] leading-[1.5] text-title text-split line-clamp-[3] mb-[10px]">
                    {{ $v['desc' . $lang] }}</div>
                <span
                    class="service-redirect font-regular text-[14px] leading-[1.5] text-gray hover:text-main">{{ __('web.xemthem') }}
                    >></span>
            </div>
        </a>
    </div>
@endif
