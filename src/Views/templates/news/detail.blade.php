@extends('layout')
@section('content')
    <div class="wrap-main">
        <div class="wrap-content">
            <div class="title-detail">
                <h1>{{ $rowDetail['name' . $lang] }}</h1>
            </div>
            {{--  <div class="date mb-3">{{ $rowDetail['created_at'] }} - {{ $rowDetail['view'] }} lượt xem</div>  --}}
            @if (!empty($rowDetailPhoto->toArray()))
                <div
                    class="mb-[20px] grid grid-cols-2 gap-[15px] sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 lg:gap-[20px]">
                    @foreach ($rowDetailPhoto as $gallery)
                        <a class="scale-img" data-fancybox="gallery{{ $rowDetail['id'] }}"
                            href="{{ assets_photo('', $gallery['photo'], '') }}"
                            data-caption="{{ $rowDetail['name' . $lang] }}">
                            @component('component.image', [
                                'class' => 'w-100',
                                'w' => $configType->news->{$gallery['type']}->images->photo->width,
                                'h' => $configType->news->{$gallery['type']}->images->photo->height,
                                'z' => 1,
                                'breakpoints' => [],
                                'is_watermarks' => false,
                                'destination' => 'news',
                                'image' => $gallery['photo'] ?? '',
                                'alt' => $setting['name' . $lang] ?? '',
                            ])
                            @endcomponent
                        </a>
                    @endforeach
                </div>
            @endif
            @include('component.content', ['content' => $rowDetail['content' . $lang]])

            <div class="share">
                <b>{{ __('web.chiase') }}:</b>
                <div class="social-plugin w-clear">
                    @include('component.share')
                </div>
            </div>

            @if ($news->count() > 0)
                <div class="newsDetail__related">
                    @if ($com !== 'chinh-sach' && $com !== 'ho-tro')
                        <div class="newsDetail__related-title">
                            <h2>{{ __('web.tinlienquan') }}</h2>
                        </div>
                        <div class="grid grid-cols-12 gap-[15px] md:gap-[20px]">
                            @foreach ($news as $v)
                                @php
                                    $col = match ($v['type']) {
                                        'thu-vien-anh' => 'col-span-6 md:col-span-3',
                                        'dich-vu' => 'col-span-6 md:col-span-4',
                                        default => 'col-span-12 md:col-span-4',
                                    };
                                @endphp
                                <div class="{{ $col }}">
                                    @if ($v['type'] == 'thu-vien-anh')
                                        @component('component.itemAlbum', ['v' => $v])
                                        @endcomponent
                                    @elseif ($v['type'] == 'dich-vu')
                                        @component('component.itemNews', ['v' => $v, 'types' => 'service'])
                                        @endcomponent
                                    @else
                                        @component('component.itemNews', ['v' => $v, 'types' => 'news'])
                                        @endcomponent
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div
                            class="policy other-news bg-white rounded-[10px] shadow-card p-[15px] flex flex-col gap-[12px]">
                            <div class="flex items-center justify-between border-b border-[var(--color-title)]/10 pb-[8px] w-max">
                                <b class="text-main text-[20px]">
                                    {!! __('web.baivietkhac') !!}
                                </b>
                            </div>
                            <ul class="flex flex-col gap-[10px] p-0 m-0 list-unstyle">
                                @foreach ($news as $v)
                                    <li>
                                        <a class="group flex items-start gap-[8px] text-[14px] leading-[1.4] text-title hover:text-main transition-all duration-300"
                                            href="{{ $v['slug' . $lang] }}" title="{{ $v['name' . $lang] }}">
                                            <span
                                                class="mt-[6px] w-[5px] h-[5px] bg-main rounded-full shrink-0 group-hover:scale-125 transition"></span>
                                            <span class="line-clamp-2 group-hover:underline">
                                                {{ $v['name' . $lang] }}
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
