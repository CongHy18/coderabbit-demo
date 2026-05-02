@extends('layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <div class="app-ecommerce">
            <form class="validation-form" novalidate method="post" action="{{ url('admin', ['com' => $com, 'act' => 'save', 'type' => $type], ['id' => $item['id'] ?? 0, 'page' => $page]) }}" enctype="multipart/form-data">
                @component('component.buttonAdd')
                @endcomponent
                {!! Flash::getMessages('admin') !!}
                <div class="row-card">
                    <div class="row">

                        <div class="col-12 col-lg-8">
                            <div class="card card-primary card-outline mb-4 text-sm">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('admin.chititdonhang') }}</h3>
                                </div>

                                <table class="table-hover table">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle" width="10%">{{ __('admin.stt') }}</th>
                                            <th class="align-middle">{{ __('admin.hinhanh') }}</th>
                                            <th class="align-middle" style="width:30%">{{ __('admin.tensanphm') }}</th>
                                            <th class="text-center align-middle">{{ __('admin.dongia') }}</th>
                                            <th class="text-right align-middle">{{ __('admin.slung') }}</th>
                                            <th class="text-right align-middle">{{ __('admin.tamtinh') }}</th>
                                        </tr>
                                    </thead>

                                    @if (empty($infoOrder))
                                        <tbody>
                                            <tr>
                                                <td colspan="100" class="text-center">{{ __('admin.khongcodliu') }}</td>
                                            </tr>
                                        </tbody>
                                    @else
                                        <tbody>
                                            @php $num = 0; @endphp
                                            @foreach ($infoOrder as $k => $v)
                                                @php
                                                    $num = $num + 1;
                                                    $options = $v['options'];

                                                    $itemProduct = $v['options']['itemProduct'];
                                                @endphp
                                                <tr>
                                                    <td class="text-center align-middle">{{ $num }}</td>
                                                    <td class="align-middle">
                                                        <a title="{{ $v['name'] }}">
                                                            <img class="img-preview" onerror="this.src='../assets/images/noimage.png';" src="{{ upload('product', $itemProduct['photo']) }}" alt="{{ $v['name'] }}" title="{{ $v['name'] }}" />
                                                        </a>
                                                    </td>
                                                    <td class="align-middle">
                                                        <p class="mb-1">{{ $v['name'] }}</p>
                                                        @if (!empty($options['properties']))
                                                            <p class="text-secondary">{{ collect($options['properties'] ?? [])->pluck('namevi')->join(' / ') }}</p>
                                                        @endif
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        <div class="price-cart-detail">
                                                            @if ($itemProduct['sale_price'])
                                                                <span class="price-new-cart-detail">{{ Func::formatMoney($itemProduct['sale_price']) }}</span>
                                                            @else
                                                                <span class="price-new-cart-detail">{{ Func::formatMoney($itemProduct['regular_price']) }}</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td class="text-right align-middle">{{ $v['qty'] }}</td>
                                                    <td class="text-right align-middle">
                                                        <div class="price-cart-detail">
                                                            @if ($itemProduct['sale_price'])
                                                                <span class="price-new-cart-detail">{{ Func::formatMoney($itemProduct['sale_price'] * $v['qty']) }}</span>
                                                            @else
                                                                <span class="price-new-cart-detail">{{ Func::formatMoney($itemProduct['regular_price'] * $v['qty']) }}</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @if (!empty($configMan->ship))
                                                <tr>
                                                    <td colspan="5" class="title-money-cart-detail">{{ __('admin.tamtinh2') }}</td>
                                                    <td colspan="1" class="cast-money-cart-detail">
                                                        {{ Func::formatMoney($item['temp_price']) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($configMan->ship))
                                                <tr>
                                                    <td colspan="5" class="title-money-cart-detail">{{ __('admin.phivnchuyn') }}</td>
                                                    <td colspan="1" class="cast-money-cart-detail">
                                                        @if ($item['ship_price'])
                                                            {{ Func::formatMoney($item['ship_price']) }}
                                                        @else
                                                            {{ __('admin.khong_dong') }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td colspan="5" class="title-money-cart-detail text-right">{{ __('admin.tonggiatridonhang') }}:
                                                </td>
                                                <td colspan="1" class="cast-money-cart-detail text-right">
                                                    <strong class="text-danger">{{ Func::formatMoney($item['total_price']) }}</strong>
                                                </td>
                                            </tr>
                                        </tbody>
                                    @endif
                                </table>

                            </div>

                            <div class="card card-primary card-outline mb-4 text-sm">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('admin.lichsdonhang') }}</h3>
                                </div>
                                <div class="card-body">
                                    <div class="timeline-container_new">
                                        <div class="timeline-new__wrapper__content--body">
                                            @foreach ($history ?? [] as $value)
                                                <div class="timeline-container_new--position">
                                                    <div class="timeline-event-contentnew__icon">
                                                        <div class="icon icon-login"><i class="fa-regular fa-calendar-days"></i>
                                                        </div>
                                                    </div>
                                                    <div class="timeline-item-new--border--padding">
                                                        <div class="timeline-new__infomation">
                                                            <div>
                                                                <span class="timeline-new__infomation__name"></span>
                                                                <span class="timeline-new__infomation__time text-primary">{{ $value['updated_at'] }}</span>
                                                            </div>

                                                            <div class="timeline-new__infomation__message">
                                                                <div class="hs-usname">
                                                                    {{ __('admin.cpnhttrangthaithanh') }} <span class="text-success">{{ Func::showName('order_status', $value['order_status'], 'namevi') }}</span>
                                                                </div>
                                                                @if (!empty($value['notes']))
                                                                    <div class="hs-usname">
                                                                        {{ __('admin.cpnhtghichudonhangthanh') }} <span class="text-success">{{ $value['notes'] }}</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="timeline-container_new--position">
                                                <div class="timeline-event-contentnew__icon">
                                                    <div class="icon icon-login"><i class="fa-regular fa-calendar-days"></i>
                                                    </div>
                                                </div>
                                                <div class="timeline-item-new--border--padding">
                                                    <div class="timeline-new__infomation">
                                                        <div>
                                                            <span class="timeline-new__infomation__name"></span>
                                                            <span class="timeline-new__infomation__time text-primary">{{ $item['updated_at'] }}</span>
                                                        </div>
                                                        <div class="timeline-new__infomation__message">
                                                            <div class="hs-usname">
                                                                {{ __('admin.donhangductaobi') }} <strong class="text-danger">{{ @$infoUser['fullname'] }}</strong>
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
                            <div class="card card-primary card-outline mb-4 text-sm">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('admin.thongtindonhang') }}</h3>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <p class="form-label">{{ __('admin.ngaydt') }}
                                            <span>{{ @$item['created_at'] }}</span>
                                        </p>
                                    </div>
                                    <div class="form-group">
                                        <p class="form-label">{{ __('admin.madonhang') }} <span class="text-primary">{{ @$item['code'] }}</span></p>
                                    </div>

                                    <div class="form-group">
                                        <p class="form-label">{{ __('admin.hoten') }} <span class="text-uppercase text-success">{{ @$infoUser['fullname'] }}</span>
                                        </p>
                                    </div>
                                    <div class="form-group">
                                        <p class="form-label">{{ __('admin.dinthoai') }} <span>{{ @$infoUser['phone'] }}</span></p>
                                    </div>
                                    <div class="form-group">
                                        <p class="form-label">{{ __('admin.email') }} <span>{{ @$infoUser['email'] }}</span></p>
                                    </div>
                                    <div class="form-group">
                                        @if (!empty($infoUser['address1']))
                                            <p class="form-label">{{ $infoUser['address1'] }}</p>
                                        @else
                                            <p class="form-label">{{ Func::showName('city', $infoUser['province'], 'name') }} -
                                                {{ Func::showName('wards', $infoUser['ward'], 'name') }}</p>
                                        @endif

                                        <p class="form-label">{{ __('admin.diachi') }} <span>{{ @$infoUser['address'] }}</span></p>
                                    </div>
                                    <div class="form-group">
                                        <p class="form-label">{{ __('admin.nidung') }} <span>{{ @$item['requirements'] }}</span></p>
                                    </div>
                                    @if (!empty($configMan->ship))
                                        <div class="form-group">
                                            <p class="form-label">{{ __('admin.phivanchuyen') }}:
                                                @if (!empty($item['ship_price']) && $item['ship_price'] > 0)
                                                    {{ Func::formatMoney($item['ship_price']) }}
                                                @else
                                                    {{ __('admin.khong_dong') }}
                                                @endif
                                            </p>

                                        </div>
                                    @endif
                                    <div class="form-group">
                                        <p class="form-label">{{ __('admin.hinhthcthanhtoan') }} <span class="text-primary">{{ Func::showName('news', $item['order_payment'], 'namevi') }}</span>
                                        </p>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">{{ __('admin.ghichu') }}</label>
                                        <textarea class="form-control text-sm" name="data[notes]" id="notes" rows="5" placeholder="{{ __('admin.ghichu2') }}"><?= @$item['notes'] ?></textarea>
                                    </div>

                                </div>
                            </div>
                            <div class="card card-primary card-outline mb-4 text-sm">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('admin.tinhtrangdonhang') }}</h3>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="order_status" class="mr-2">{{ __('admin.tinhtrang') }}</label>
                                        {{ Func::orderStatus(@$item['order_status'] ,0,$langadmin) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="id" value="{{ !empty($item['id']) && $item['id'] > 0 ? $item['id'] : '' }}">
                    <input name="csrf_token" type="hidden" value="{{ csrf_token() }}">
                    @component('component.buttonAdd')
                    @endcomponent
                </div>
            </form>
        </div>
    </div>
@endsection
