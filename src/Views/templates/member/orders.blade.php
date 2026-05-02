@extends('layout')
@section('content')
    <section class="section-info-user">
        <div class="container-custom">
            <div class="max-width py-3">
                <div class="box_info">
                    <div class="flex_info">
                        <div class="left_info">
                            @include('layout.toolMember')
                        </div>
                        <div class="right-info">
                            <div class="title-user-info">
                                <span>
                                    @if (!empty($order_detail['code']))
                                        {{ __('web.donhang') }}
                                        <span>
                                            #{{ @$order_detail['code'] }}
                                        </span>
                                    @else
                                        {{ __('web.tatcadonhang') }}
                                    @endif
                                </span>
                            </div>
                            @if (!empty($orderStatus))
                                <div class="navbar-order">
                                    <a href="{{ url('member.orders') }}?status=0"
                                        class="{{ !isset($_REQUEST['status']) ? 'active' : '' }}">All</a>
                                    @foreach ($orderStatus as $v)
                                        <a href="{{ url('member.orders') }}?status={{ $v['id'] }}"
                                            class="{{ isset($_REQUEST['status']) && $_REQUEST['status'] == $v['id'] ? 'active' : '' }}">{{ $v['name' . $lang] }}</a>
                                    @endforeach
                                </div>
                            @endif
                            @if (isset($orders))
                                @if (!empty($orders) && $orders->isNotEmpty())
                                    @foreach ($orders as $v)
                                        <div class="item-order">
                                            <p class="code">
                                                {{ __('web.donhang') }} <a
                                                    href="{{ url('member.orders') }}?code={{ $v['code'] }}"><span>#{{ $v['code'] }}</span></a>
                                                <span
                                                    class="order_status btn btn-{{ $v->getStatus->class_order }}">{{ $v->getStatus->namevi }}</span>
                                                <span class="total-price">{{ Func::formatMoney($v['total_price']) }}</span>
                                            </p>
                                            <div class="date-order"><i class="fa-light fa-calendar"></i>
                                                {{ \Carbon\Carbon::parse($v->created_at)->format('d/m/Y H:i a') }}</div>
                                            <div class="product-show-order">
                                                @foreach (json_decode($v['order_detail'], true) as $pro)
                                                    <div class="item-product-order">
                                                        <div class="pic-product-order">
                                                            <img src="{{ assets_photo('120x120x1', $pro['options']['itemProduct']['photo'], 'thumbs') }}"
                                                                alt="{{ $v['name' . $lang] }}">
                                                        </div>
                                                        <div class="in4-product-order">
                                                            <p class="name-product-order">
                                                                {{ $pro['options']['itemProduct']['name' . $lang] }}</p>
                                                            @if (!empty($pro['options']['itemProduct']['code']))
                                                                <p class="code-product-order">SKU:
                                                                    {{ $pro['options']['itemProduct']['code'] ?? __('web.dangcapnhat') }}
                                                                </p>
                                                            @endif
                                                            <p class="quanlity-product-order">{{ __('web.soluong') }}:
                                                                {{ $pro['qty'] }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                    {!! $orders->appends(request()->query())->links() !!}
                                @else
                                    @if (!isset($_REQUEST['status']))
                                        <i>{{ __('web.banchuacodonhangnao') }}. <a
                                                href="{{ url('san-pham') }}">{{ __('web.dathangngay') }}!</a></i>
                                    @else
                                        <i>{{ __('web.khongtimthaydonhang') }}.</i>
                                    @endif
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
