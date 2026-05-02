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
                            <div class="user-info-order">
                                <div class="row">
                                    <div class="col-12 col-lg-8">
                                        <div class="card card-primary card-outline text-sm mb-4">
                                            <div class="card-header">
                                                <h3 class="card-title">{{ __('web.chitietdonhang') }}</h3>
                                            </div>

                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th class="align-middle text-center" width="10%">STT</th>
                                                        <th class="align-middle">{{ __('web.hinhanh') }}</th>
                                                        <th class="align-middle" style="width:30%">
                                                            {{ __('web.tensanpham') }}</th>
                                                        <th class="align-middle text-center">{{ __('web.dongia') }}</th>
                                                        <th class="align-middle text-right">{{ __('web.soluong') }}</th>
                                                        <th class="align-middle text-right">{{ __('web.tamtinh') }}</th>
                                                    </tr>
                                                </thead>

                                                @if (empty($infoOrder))
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="100" class="text-center">
                                                                {{ __('web.khongcodulieu') }}</td>
                                                        </tr>
                                                    </tbody>
                                                @else
                                                    <tbody>
                                                        @php $num = 0 ; @endphp
                                                        @foreach ($infoOrder as $k => $v)
                                                            @php
                                                                $num = $num + 1;
                                                                $options = $v['options'];

                                                                $itemProduct = $v['options']['itemProduct'];
                                                            @endphp
                                                            <tr>
                                                                <td class="align-middle text-center">{{ $num }}
                                                                </td>
                                                                <td class="align-middle">
                                                                    <a title="{{ $v['name'] }}">
                                                                        <img class="img-preview"
                                                                            onerror="this.src='../assets/images/noimage.png';"
                                                                            src="{{ upload('product', $itemProduct['photo']) }}"
                                                                            alt="{{ $v['name'] }}"
                                                                            title="{{ $v['name'] }}" />
                                                                    </a>
                                                                </td>
                                                                <td class="align-middle">
                                                                    <p class=" mb-1">{{ $v['name'] }}</p>

                                                                    @foreach ($options['properties'] as $kp => $vp)
                                                                        <p class="text-primary">{{ $vp['name'.$lang] }}</p>
                                                                        <br />
                                                                    @endforeach
                                                                </td>
                                                                <td class="align-middle text-center">
                                                                    <div class="price-cart-detail">
                                                                        @if ($itemProduct['sale_price'])
                                                                            <span
                                                                                class="price-new-cart-detail">{{ Func::formatMoney($itemProduct['sale_price']) }}</span>
                                                                        @else
                                                                            <span
                                                                                class="price-new-cart-detail">{{ Func::formatMoney($itemProduct['regular_price']) }}</span>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                                <td class="align-middle text-right">{{ $v['qty'] }}
                                                                </td>
                                                                <td class="align-middle text-right">
                                                                    <div class="price-cart-detail">
                                                                        @if ($itemProduct['sale_price'])
                                                                            <span
                                                                                class="price-new-cart-detail">{{ Func::formatMoney($itemProduct['sale_price'] * $v['qty']) }}</span>
                                                                        @else
                                                                            <span
                                                                                class="price-new-cart-detail">{{ Func::formatMoney($itemProduct['regular_price'] * $v['qty']) }}</span>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                        @if (!empty($configMan->ship))
                                                            <tr>
                                                                <td colspan="5" class="title-money-cart-detail">
                                                                    {{ __('web.tamtinh') }}:
                                                                </td>
                                                                <td colspan="1" class="cast-money-cart-detail">
                                                                    {{ Func::formatMoney($item['temp_price']) }}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                        @if (!empty($configMan->ship))
                                                            <tr>
                                                                <td colspan="5" class="title-money-cart-detail">
                                                                    {{ __('web.phivanchuyen') }}:</td>
                                                                <td colspan="1" class="cast-money-cart-detail">
                                                                    @if ($item['ship_price'])
                                                                        {{ Func::formatMoney($item['ship_price']) }}
                                                                    @else
                                                                        {{ __('web.khong_dong') }}
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endif
                                                        <tr>
                                                            <td colspan="5" class="title-money-cart-detail text-right">
                                                                {{ __('web.tonggiatridonhang') }}:
                                                            </td>
                                                            <td colspan="1" class="cast-money-cart-detail text-right">
                                                                <strong
                                                                    class="text-danger">{{ Func::formatMoney($item['total_price']) }}</strong>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                @endif
                                            </table>

                                        </div>

                                        <div class="card card-primary card-outline text-sm mb-4">
                                            <div class="card-header">
                                                <h3 class="card-title">{{ __('web.lichsudonhang') }}</h3>
                                            </div>
                                            <div class="card-body">
                                                <div class="timeline-container_new">
                                                    <div class="timeline-new__wrapper__content--body">
                                                        @foreach ($history ?? [] as $value)
                                                            <div class="timeline-container_new--position">
                                                                <div class="timeline-event-contentnew__icon">
                                                                    <div class="icon icon-login"><i
                                                                            class="fa-regular fa-calendar-days"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="timeline-item-new--border--padding">
                                                                    <div class="timeline-new__infomation">
                                                                        <div>
                                                                            <span
                                                                                class="timeline-new__infomation__name"></span>
                                                                            <span
                                                                                class="timeline-new__infomation__time text-primary"><b>{{ $value['updated_at'] }}</b></span>
                                                                        </div>

                                                                        <div class="timeline-new__infomation__message">
                                                                            <div class="hs-usname">
                                                                                + {{ __('web.capnhattrangthaithanh') }}
                                                                                <span
                                                                                    class="text-success"><b>{{ Func::showName('order_status', $value['order_status'], 'name'.$lang) }}</b></span>
                                                                            </div>
                                                                            @if (!empty($value['notes']))
                                                                                <div class="hs-usname">
                                                                                    +
                                                                                    {{ __('web.capnhatghichudonhangthanh') }}
                                                                                    <span
                                                                                        class="text-success"><b>{{ $value['notes'] }}</b></span>
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                        <div class="timeline-container_new--position">
                                                            <div class="timeline-event-contentnew__icon">
                                                                <div class="icon icon-login"><i
                                                                        class="fa-regular fa-calendar-days"></i>
                                                                </div>
                                                            </div>
                                                            <div class="timeline-item-new--border--padding">
                                                                <div class="timeline-new__infomation">
                                                                    <div>
                                                                        <span class="timeline-new__infomation__name"></span>
                                                                        <span
                                                                            class="timeline-new__infomation__time text-primary"><b>{{ $item['updated_at'] }}</b></span>
                                                                    </div>
                                                                    <div class="timeline-new__infomation__message">
                                                                        <div class="hs-usname">
                                                                            + {{ __('web.donhangduoctaoboi') }} <strong
                                                                                class="text-danger">{{ @$infoUser['fullname'] }}</strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-4">
                                        <div class="card card-primary card-outline text-sm mb-4">
                                            <div class="card-header">
                                                <h3 class="card-title">{{ __('web.thongtindonhang') }}</h3>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <p class="form-label">{{ __('web.ngaydat') }}:
                                                        <span>{{ @$item['created_at'] }}</span>
                                                    </p>
                                                </div>
                                                <div class="form-group">
                                                    <p class="form-label">{{ __('web.madonhang') }}: <span
                                                            class="text-primary">{{ @$item['code'] }}</span></p>
                                                </div>

                                                <div class="form-group">
                                                    <p class="form-label">{{ __('web.hoten') }}: <span
                                                            class="text-uppercase text-success">{{ @$infoUser['fullname'] }}</span>
                                                    </p>
                                                </div>
                                                <div class="form-group">
                                                    <p class="form-label">{{ __('web.dienthoai') }}:
                                                        <span>{{ @$infoUser['phone'] }}</span>
                                                    </p>
                                                </div>
                                                <div class="form-group">
                                                    <p class="form-label">Email: <span>{{ @$infoUser['email'] }}</span>
                                                    </p>
                                                </div>
                                                <div class="form-group">
                                                    <p class="form-label">{{ __('web.diachi') }}:
                                                        <span>{{ Nina::showAddress($infoUser['address'] ?? '', $infoUser['city'] ?? '', $infoUser['district'] ?? '', $infoUser['ward'] ?? '') }}</span>
                                                    </p>
                                                </div>
                                                <div class="form-group">
                                                    <p class="form-label">{{ __('web.noidung') }}:
                                                        <span>{{ @$item['requirements'] }}</span>
                                                    </p>
                                                </div>
                                                @if (!empty($configMan->ship))
                                                    <div class="form-group">
                                                        <p class="form-label">{{ __('web.phivanchuyen') }}:
                                                            @if (!empty($item['ship_price']) && $item['ship_price'] > 0)
                                                                {{ Func::formatMoney($item['ship_price']) }}
                                                            @else
                                                                {{ __('web.khong_dong') }}
                                                            @endif
                                                        </p>

                                                    </div>
                                                @endif
                                                <div class="form-group">
                                                    <p class="form-label">{{ __('web.hinhthucthanhtoan') }}: <span
                                                            class="text-primary">{{ Func::showName('news', $item['order_payment'], 'name'.$lang) }}</span>
                                                    </p>
                                                </div>

                                                <div class="form-group">
                                                    <p class="form-label">{{ __('web.ghichu') }}:
                                                        <span>{{ !empty($item['notes']) ? $item['notes'] : __('web.khongcoghichu') . '!!!' }}</span>
                                                    </p>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="card card-primary card-outline text-sm mb-4">
                                            <div class="card-header">
                                                <h3 class="card-title">{{ __('web.tinhtrangdonhang') }}</h3>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <label for="order_status"
                                                        class="mr-2">{{ __('web.tinhtrang') }}:</label>
                                                    <span
                                                        class="text-primary"><b>{{ Func::showName('order_status', @$item['order_status'], 'name'.$lang) }}</b></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <link href="assets/css/order_detail.css" rel="stylesheet">
@endpush
