@extends('layout')
@section('content')
    <div class="wrap-main">
        <div class="wrap-content">
            <div class="title-main">
                <h1>{{ $titleMain }}</h1>
            </div>
            @if ($news->count() > 0)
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
                {!! $news->links() !!}
            @else
                <div class="alert alert-warning w-100" role="alert">
                    <strong>{{ __('web.dangcapnhatnoidung') }}</strong>
                </div>
            @endif
        </div>
    </div>
@endsection
