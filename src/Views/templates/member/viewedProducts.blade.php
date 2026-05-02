@extends('layout')
@section('content')
    <section>
        <div class="container-custom">
            <div class="max-width py-3">
                <div class="box_info">
                    <div class="flex_info">
                        <div class="left_info">
                            @include('layout.toolMember')
                        </div>
                        <div class="right_info">
                            <div class="title-user-info">
                                <span>{{ __('web.sanphamdaxem') }}</span>
                            </div>
                            @if (!empty($product) && $product->isNotEmpty())
                                <div class="grid-product">
                                    @foreach ($product as $v)
                                        @component('component.itemProduct', ['product' => $v, 'currentType' => 'san-pham', 'isLazy' => true])
                                        @endcomponent
                                    @endforeach
                                </div>
                                {!! $product->appends(request()->query())->links() !!}
                            @else
                                <div class="alert alert-warning w-100" role="alert">
                                    <strong>{{ __('web.khongtimthayketqua') }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
