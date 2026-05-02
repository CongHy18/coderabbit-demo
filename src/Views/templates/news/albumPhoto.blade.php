@extends('layout')
@section('content')
    <section>
        <div class="wrap-content mb-4">
            <div class="title-main">
                <h1>{{ $titleMain }}</h1>
            </div>
            @if ($photo->count() > 0)
                <div class="grid grid-cols-2 gap-[15px] md:grid-cols-3 md:gap-[20px] lg:grid-cols-3">
                    @foreach ($photo as $k => $v)
                        <div class="album-item relative rounded-[10px] overflow-hidden">
                            <div class="scale-img cursor-pointer" data-fancybox="album"
                                data-src="{{ assets_photo('', $v['photo'], '') }}">
                                <img class="w-full"
                                    onerror="this.src=`{{ thumbs('thumbs/' . $v->img->thumb . '/assets/images/noimage.png.webp') }}`"
                                    src="{{ assets_photo($v->img->thumb, $v['photo'], 'thumbs') }}"
                                    alt="{{ $v['name' . $lang] }}" width="{{ $v->img->width }}"
                                    height="{{ $v->img->height }}">
                            </div>
                            <div
                                class="album-expand absolute top-0 left-0 w-full h-full transition flex justify-center items-center">
                                <i class="fa-solid fa-expand"></i>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-warning w-100" role="alert">
                    <strong>{{ __('web.dangcapnhatnoidung') }}</strong>
                </div>
            @endif
        </div>
    </section>
@endsection
