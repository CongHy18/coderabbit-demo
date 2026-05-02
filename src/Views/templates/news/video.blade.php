@extends('layout')
@section('content')
    <div class="wrap-main">
        <div class="wrap-content">
            <div class="title-main">
                <h1>{{ $titleMain }}</h1>
            </div>
            @if ($news->count() > 0)
                <div class="grid grid-cols-2 gap-[15px] md:grid-cols-3 md:gap-[20px] lg:grid-cols-4">
                    @foreach ($news as $k => $v)
                        <div class="video-item">
                            <div class="scale-img cursor-pointer rounded-[10px] overflow-hidden" data-fancybox
                                data-src="{{ Func::get_youtube_shorts($v->options2['link-youtube'] ?? '') }}">
                                @if ($v->img->photo !== null)
                                    <img class="w-full"
                                        onerror="this.src=`{{ thumbs('thumbs/' . $v->img->photo->thumb . '/assets/images/noimage.png.webp') }}`"
                                        src="{{ assets_photo($v->img->photo->thumb, $v['photo'], 'thumbs') }}"
                                        alt="{{ $v['name' . $lang] }}" width="{{ $v->img->photo->width }}"
                                        height="{{ $v->img->photo->height }}">
                                @else
                                    <img class="w-full"
                                        src="https://img.youtube.com/vi/{{ Func::getYoutube($v->options2['link-youtube']) }}/hqdefault.jpg" />
                                @endif
                            </div>
                            <h3 class="mt-[10px] text-center font-bold fsz:16 capitalize">
                                {{ $v['name' . $lang] }}
                            </h3>
                        </div>
                    @endforeach
                </div>
                {!! $news->links() !!}
            @else
                <div class="alert alert-warning w-100" role="alert">
                    <strong>{{ __('web.dangcapnhatnoidung') }}</strong>
                </div>
            @endif
        </div>
    </div>
@endsection
