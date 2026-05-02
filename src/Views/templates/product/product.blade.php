@extends('layout')
@section('content')
    <div class="wrap-main">
        <div class="wrap-content">
            <div class="title-main">
                <h1>{{ $titleMain }}</h1>
            </div>

            @if ($com != 'tim-kiem' && env('FILTER_ENABLED', true))
                <div class="sort-select" x-data="{ open: false }">
                    <p class="click-sort" @click="open = ! open">Sắp xếp: <span class="sort-show">Mới nhất</span></p>
                    <div class="sort-select-main sort" x-show="open">
                        <p><a data-sort="1"
                                class="{{ Request()->sort == 1 || empty(Request()->sort) ? 'check' : '' }}"><i></i>Mới
                                nhất</a></p>
                        <p><a data-sort="2" class="{{ Request()->sort == 2 ? 'check' : '' }}"><i></i>Cũ nhất</a></p>
                        <p><a data-sort="3" class="{{ Request()->sort == 3 ? 'check' : '' }}"><i></i>Giá cao đến thấp</a>
                        </p>
                        <p><a data-sort="4" class="{{ Request()->sort == 4 ? 'check' : '' }}"><i></i>Giá thấp đến cao</a>
                        </p>
                        <input type="hidden" name="url" class="url-search" value="{{ Request()->url() }}" />
                    </div>
                </div>
            @endif

            <div class="grid {{ $com != 'tim-kiem' && env('CATEGORY_ENABLED', true) ? 'lg:grid-cols-[25%_1fr] lg:gap-[20px]' : 'grid-cols-1' }}">

                @if ($com != 'tim-kiem' && env('CATEGORY_ENABLED', true))
                    @include('component.page.category')
                @endif

                <div class="product-wrapper__inner">
                    @if ($product->count() > 0)
                        <div class="grid {{ $com != 'tim-kiem' && env('CATEGORY_ENABLED', true) ? 'grid-cols-2 gap-[30px_15px] md:grid-cols-3' : 'grid-cols-2 gap-[30px_15px] md:grid-cols-3'}}">
                            @foreach ($product as $v)
                                @include('component.itemProduct', ['product' => $v])
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-warning w-100" role="alert">
                            <strong>{{ __('web.dangcapnhatnoidung') }}</strong>
                        </div>
                    @endif
                    {!! $product->appends(request()->query())->onEachSide(0)->links() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
