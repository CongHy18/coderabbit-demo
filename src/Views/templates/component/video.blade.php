@php
    $types = $types ?? 'default';
@endphp

@if ($types === 'select')
    <div class="video-main">
        <div class="img-video h-100 scale-img text-decoration-none position-relative" data-fancybox="video"
            data-src="https://www.youtube.com/embed/{{ Func::getYoutube($videonb[0]['link']) }}"
            title="{{ $videonb[0]['name' . $lang] }}">
            @if ($videonb[0]['photo'] !== null)
                @component('component.image', [
                    'class' => 'w-100',
                    'w' => 380,
                    'h' => 250,
                    'z' => 1,
                    'breakpoints' => [
                        412 => 380,
                    ],
                    'is_watermarks' => false,
                    'destination' => 'news',
                    'image' => $videonb[0]['photo'] ?? '',
                    'alt' => $videonb[0]['name' . $lang] ?? '',
                ])
                @endcomponent
            @else
                <img class="w-100"
                    src="https://img.youtube.com/vi/{{ Func::getYoutube($videonb[0]['link']) }}/hqdefault.jpg" />
            @endif
            <div class="play-icon">
                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px"
                    y="0px" height="70px" width="70px" viewBox="0 0 100 100" enable-background="new 0 0 100 100"
                    xml:space="preserve">
                    <path class="play-icon-stroke-solid" fill="none" stroke="white" d="M49.9,2.5C23.6,2.8,2.1,24.4,2.5,50.4C2.9,76.5,24.7,98,50.3,97.5c26.4-0.6,47.4-21.8,47.2-47.7
                                                            C97.3,23.7,75.7,2.3,49.9,2.5"></path>
                    <path class="play-icon-stroke-dotted" fill="none" stroke="white" d="M49.9,2.5C23.6,2.8,2.1,24.4,2.5,50.4C2.9,76.5,24.7,98,50.3,97.5c26.4-0.6,47.4-21.8,47.2-47.7
                                                            C97.3,23.7,75.7,2.3,49.9,2.5"></path>
                    <path class="play-icon-icon" fill="white"
                        d="M38,69c-1,0.5-1.8,0-1.8-1.1V32.1c0-1.1,0.8-1.6,1.8-1.1l34,18c1,0.5,1,1.4,0,1.9L38,69z">
                    </path>
                </svg>
            </div>
        </div>
    </div>
    <select class="list-video" aria-label="List video">
        @foreach ($videonb as $k => $v)
            <option value="{{ $v['id'] }}">{{ $v['name' . $lang] }}</option>
        @endforeach
    </select>
@elseif ($types === 'fotorama')
    <div class="fotorama" data-nav="thumbs" data-thumbwidth="{{ device() == 'mobile' ? '120' : '285' }}"
        data-thumbheight="{{ device() == 'mobile' ? '80' : '160' }}"
        data-height="{{ device() == 'mobile' ? '250' : '500' }}" data-max-width="100%"
        data-thumbmargin="{{ device() == 'mobile' ? '10' : '20' }}" data-width="100%" data-ratio="16/9" data-visible="4"
        data-videoplay="true" thumbborderwidth="1" data-stopautoplayontouch="false">
        @foreach ($videonb as $key => $v)
            <div class="items-video w-100 h-100"
                data-thumb="{{ !empty($v->photo)
                    ? assets_photo('news', '145x100x1', $v->photo, 'thumbs')
                    : 'https://img.youtube.com/vi/' . Func::getYoutube($v['link']) . '/mqdefault.jpg' }}">
                <div class="items-fotorama overflow-hidden w-100 h-100" data-fancybox="video"
                    data-src="https://www.youtube.com/embed/{{ Func::getYoutube($v['link']) }}">
                    <div class="img-video w-100 h-100 rounded:15 scale-img position-relative image-fotorama">
                        @if (!empty($v->photo))
                            @component('component.image', [
                                'class' => 'w-100 h-100',
                                'w' => 1200,
                                'h' => 500,
                                'z' => 1,
                                'breakpoints' => [
                                    412 => 1200,
                                ],
                                'is_watermarks' => false,
                                'destination' => 'news',
                                'image' => $v['photo'],
                                'alt' => $v['name' . $lang] ?? '',
                            ])
                            @endcomponent
                        @else
                            <img class="w-100 h-100"
                                src="https://img.youtube.com/vi/{{ Func::getYoutube($v['link']) }}/hqdefault.jpg"
                                alt="{{ $v['name' . $lang] ?? '' }}">
                        @endif

                        <div class="play-icon">
                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" height="70px" width="70px"
                                viewBox="0 0 100 100" enable-background="new 0 0 100 100" xml:space="preserve">
                                <path class="play-icon-stroke-solid" fill="none" stroke="white" d="M49.9,2.5C23.6,2.8,2.1,24.4,2.5,50.4C2.9,76.5,24.7,98,50.3,97.5c26.4-0.6,47.4-21.8,47.2-47.7
                                                            C97.3,23.7,75.7,2.3,49.9,2.5"></path>
                                <path class="play-icon-stroke-dotted" fill="none" stroke="white" d="M49.9,2.5C23.6,2.8,2.1,24.4,2.5,50.4C2.9,76.5,24.7,98,50.3,97.5c26.4-0.6,47.4-21.8,47.2-47.7
                                                            C97.3,23.7,75.7,2.3,49.9,2.5"></path>
                                <path class="play-icon-icon" fill="white"
                                    d="M38,69c-1,0.5-1.8,0-1.8-1.1V32.1c0-1.1,0.8-1.6,1.8-1.1l34,18c1,0.5,1,1.4,0,1.9L38,69z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@elseif ($types === 'slider')
    <div class="item-video">
        <div class="inner-video types overflow-hidden" data-fancybox="video"
            data-src="https://www.youtube.com/embed/{{ Func::getYoutube($video->options2['link-youtube']) }}">
            <div class="image-video rounded-[10px] h-[460px] lazy relative scale-img position-relative">
                @if ($video['photo'] !== null)
                    @component('component.image', [
                        'class' => 'w-full lazy',
                        'w' => $video->img->photo->width,
                        'h' => $video->img->photo->height,
                        'z' => 1,
                        'breakpoints' => [
                            412 => $video->img->photo->width,
                        ],
                        'is_watermarks' => false,
                        'destination' => 'news',
                        'image' => $video['photo'] ?? '',
                        'alt' => $video['name' . $lang] ?? '',
                    ])
                    @endcomponent
                @else
                    <img class="w-full"
                        src="https://img.youtube.com/vi/{{ Func::getYoutube($video->options2['link-youtube']) }}/hqdefault.jpg" />
                @endif

                <div class="play-icon">
                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                        x="0px" y="0px" height="70px" width="70px" viewBox="0 0 100 100"
                        enable-background="new 0 0 100 100" xml:space="preserve">
                        <path class="play-icon-stroke-solid" fill="none" stroke="white" d="M49.9,2.5C23.6,2.8,2.1,24.4,2.5,50.4C2.9,76.5,24.7,98,50.3,97.5c26.4-0.6,47.4-21.8,47.2-47.7
                                                            C97.3,23.7,75.7,2.3,49.9,2.5"></path>
                        <path class="play-icon-stroke-dotted" fill="none" stroke="white" d="M49.9,2.5C23.6,2.8,2.1,24.4,2.5,50.4C2.9,76.5,24.7,98,50.3,97.5c26.4-0.6,47.4-21.8,47.2-47.7
                                                            C97.3,23.7,75.7,2.3,49.9,2.5"></path>
                        <path class="play-icon-icon" fill="white"
                            d="M38,69c-1,0.5-1.8,0-1.8-1.1V32.1c0-1.1,0.8-1.6,1.8-1.1l34,18c1,0.5,1,1.4,0,1.9L38,69z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
@endif
