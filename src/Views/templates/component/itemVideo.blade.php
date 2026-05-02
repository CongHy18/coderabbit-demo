<div class="items-video">
    <div class="img card-image block overflow-hidden " data-fancybox="video"
        data-src="https://www.youtube.com/embed/{{ Func::get_youtube_shorts($news['link']) }}" title="{{ $news['name' . $lang] }}">
        <div class="img-video scale-img position-relative rounded:10 image-video">
                @if ($news['photo'] !== null)
             @component('component.image', [
                'class' => 'w-100 lazy',
                'w' => $configType->news->{$news['type']}->images->photo->width,
                'h' => $configType->news->{$news['type']}->images->photo->height,
                'z' => 1,
                'breakpoints' => [
                    412 => $configType->news->{$news['type']}->images->photo->width,
                ],
                'is_watermarks' => false,
                'destination' => 'news',
                'image' => $news['photo'] ?? '',
                'alt' => $news['name' . $lang] ?? '',
            ])
            @endcomponent
            @else
                <img class="w-100" src="https://img.youtube.com/vi/{{ Func::getYoutube($news['link']) }}/hqdefault.jpg" />
            @endif
            <div class="play-icon">
                <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" height="70px"
                    width="70px" viewBox="0 0 100 100" enable-background="new 0 0 100 100"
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
        <h3 class="line-height:normal">
            <a href="{{ $news[$sluglang] }}" class="text-split clr-text:title fml:bold text-center text-uppercase mt:10 fsz:18">{{ $news['name' . $lang] }}</a>
        </h3>
    </div>
</div>
