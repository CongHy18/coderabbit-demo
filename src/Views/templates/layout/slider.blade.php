@if (!empty($slideshow->toArray()))
    <slider class="slider-wrapper">
        <div class="splide splide-custom" data-type="" data-arrows="true" data-autoplay="true" data-interval="3000"
            data-speed="1000" data-pagination="false" data-per-page="1" data-gap="0" data-per-page-md="1"
            data-per-page-sm="1" data-gap-md="0" data-gap-sm="0">
            <div class="splide__track">
                <div class="splide__list">
                    @foreach ($slideshow as $v)
                        <div class="splide__slide">
                            <div class="block relative">
                                @include('component.image', [
                                    'class' => 'w-full',
                                    'w' => $v->img->width,
                                    'h' => $v->img->height,
                                    'z' => 1,
                                    'breakpoints' => [],
                                    'is_watermarks' => false,
                                    'destination' => 'photo',
                                    'image' => $v['photo'] ?? '',
                                    'alt' => $v['name' . $lang] ?? '',
                                ])
                                {{--  <div
                                    class="slideshow-inner absolute inset-0 max-w-[1300px] mx-auto px-[15px] flex items-center justify-start">
                                    <div class="slideshow-text flex flex-col gap-[10px]">
                                        <div class="slideshow-text__name font-bold text-[18px] md:text-[24px] lg:text-[32px] text-white uppercase leading-[1.2]">
                                            {{ $v['name' . $lang] ?? '' }}
                                        </div>

                                        <div class="slideshow-text__desc font-xbold text-[20px] md:text-[45px] lg:text-[70px] text-white uppercase leading-[1.1] mb-0 md:mb-[30px] lg:mb-[50px]">
                                            {{ $v['desc' . $lang] ?? '' }}
                                        </div>

                                        <a href="{{ $v['link'] }}" target="_blank" class="group flex items-center justify-between w-[150px] md:w-[180px] px-[8px] py-[6px] rounded-full bg-gray-200 text-main text-[12px] md:text-[14px] font-medium transition-all duration-300 hover:bg-main hover:text-white hover:shadow">
                                            <span class="flex-1 text-center">{{ __('web.khamphangay') }}</span>
                                            <div class="relative flex items-center justify-center w-[28px] h-[28px] md:w-[32px] md:h-[32px]">
                                                <div
                                                    class="absolute inset-0 rounded-full border border-dashed border-main transition-all duration-300 group-hover:border-white group-hover:rotate-90">
                                                </div>
                                                <div
                                                    class="flex items-center justify-center w-[22px] h-[22px] md:w-[26px] md:h-[26px] rounded-full bg-main text-white transition-all duration-300 group-hover:bg-white group-hover:text-main">
                                                    <i class="fa-solid fa-chevron-right text-[9px] md:text-[10px]"></i>
                                                </div>
                                            </div>
                                        </a>

                                    </div>
                                </div>  --}}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </slider>
@endif
