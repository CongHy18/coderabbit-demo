@if ($result->total() > 0)
    @if ($format == 'paging')
        <div class="grid grid-cols-2 gap-[10px] md:grid-cols-3 lg:grid-cols-3 lg:gap-[25px]">
            @foreach ($result as $v)
                @include('component.itemProduct', ['product' => $v])
            @endforeach
        </div>
        {!! $result->appends(request()->query())->links('pagination.paging-ajax') !!}
    @elseif($format == 'splide')
        <div class="splide ajaxProduct splide-custom" data-type="slides" data-arrows="false" data-autoplay="true"
            data-interval="3000" data-speed="1000" data-pagination="false" data-per-page="3" data-per-page-md="2"
            data-per-page-sm="1" data-gap="32" data-gap-md="15" data-gap-sm="10">
            <div class="splide__track">
                <div class="splide__list">
                    @foreach ($result as $v)
                        <div class="splide__slide">
                            @include('component.itemProduct', ['product' => $v])
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@else
    <div class="alert alert-warning w-100" role="alert">
        <strong>{{ __('web.noidungdangcapnhat') }}</strong>
    </div>
@endif
