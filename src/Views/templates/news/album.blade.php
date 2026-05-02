@extends('layout')
@section('content')
    <div class="wrap-main">
        <div class="wrap-content">
            <div class="title-main">
                <h1>{{ $titleMain }}</h1>
            </div>
            @if ($news->count() > 0)
                <div class="grid grid-cols-2 gap-[15px] md:grid-cols-3 md:gap-[20px] lg:grid-cols-3">
                    @foreach ($news as $k => $v)
                        <div class="album-item relative rounded-[10px] overflow-hidden">
                            <div class="scale-img cursor-pointer" data-fancybox="album{{ $v['id'] }}"
                                data-src="{{ assets_photo('', $v['photo'], '') }}">
                                <img class="w-full"
                                    onerror="this.src=`{{ thumbs('thumbs/' . $v->img->photo->thumb . '/assets/images/noimage.png.webp') }}`"
                                    src="{{ assets_photo($v->img->photo->thumb, $v['photo'], 'thumbs') }}"
                                    alt="{{ $v['name' . $lang] }}" width="{{ $v->img->photo->width }}"
                                    height="{{ $v->img->photo->height }}">
                            </div>
                            @foreach ($v->getPhotos('news')->where('type', $v['type'])->get() as $gallery)
                                <div class="hidden" data-fancybox="album{{ $v['id'] }}"
                                    data-src="{{ assets_photo('', $gallery['photo'], '') }}">
                                    <img onerror="this.src=`{{ thumbs('thumbs/' . $v->img->photo->thumb . '/assets/images/noimage.png.webp') }}`"
                                        src="{{ assets_photo($v->img->photo->thumb, $gallery['photo'], 'thumbs') }}"
                                        alt="{{ $v['name' . $lang] }}" width="{{ $v->img->photo->width }}"
                                        height="{{ $v->img->photo->height }}">
                                </div>
                            @endforeach
                            <div
                                class="album-expand absolute top-0 left-0 w-full h-full transition flex justify-center items-center">
                                <i class="fa-solid fa-expand"></i>
                            </div>
                            <div
                                class="album-item__info min-h-[175px] flex flex-col items-start justify-end gap-[10px] absolute left-0 bottom-0 w-full p-[20px] bg-[linear-gradient(180deg,_transparent,_#114C27)] transition">
                                <div
                                    class="album-item__slogan text-white text-[16px] font-semi uppercase line-clamp-1 flex items-center gap-[5px]">
                                    <span class="line block w-[26px] h-[2px] bg-white rounded-[12px]"></span>
                                    <span>{{ $setting['name' . $lang] }}</span>
                                </div>
                                <div class="album-item__name text-white text-[20px] font-bold uppercase line-clamp-1">
                                    {{ $v['name' . $lang] }}
                                </div>
                            </div>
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
