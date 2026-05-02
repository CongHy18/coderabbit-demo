@php
    $type = $type ?? 'default';
@endphp

@if ($type === 'page')
    <div class="user-tiktok">
        {!! Func::TikTokPage($optSetting['tiktok']) !!}
        {{--  {!! Func::TikTokPage('https://www.tiktok.com/@letuankhang2002') !!}  --}}

    </div>
@else
    {!! Func::tiktokIframe($optSetting['tiktok']) !!}

    {{--  <div class="items-tiktok">
        <blockquote class="tiktok-embed" cite="{{ 'https://www.tiktok.com/@letuankhang2002/video/7527258883841101073' }}" data-video-id="{!! Func::getTiktok('https://www.tiktok.com/@letuankhang2002/video/7527258883841101073') !!}"
            style="width: 100%;">
            <section> </section>
        </blockquote>
        <script async src="https://www.tiktok.com/embed.js"></script>
    </div>  --}}
@endif
