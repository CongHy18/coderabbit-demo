@extends('layout')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <div class="row">
            <!-- Earning Reports -->
            <div class="mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('admin.bangdiukhin') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-sm">
                            <div class="col-xl-3 col-md-6">
                                <a class="my-info-box info-box mb-lg-0"
                                    href="{{ url('admin', ['com' => 'setting', 'act' => 'man', 'type' => 'cau-hinh']) }}"
                                    title="{{ __('admin.cauhinhwebsite') }}">
                                    <span class="my-info-box-icon info-box-icon bg-primary"><i
                                            class="ti ti-world"></i></span>
                                    <div class="info-box-content text-dark">
                                        <span class="info-box-text text-capitalize">{{ __('admin.cuhinhwebsite') }}</span>
                                        <span class="info-box-number">{{ __('admin.viewmore') }}</span>
                                    </div>
                                </a>
                            </div>
                            @if (\Auth::guard('admin')->user()->role == 3)
                                <div class="col-xl-3 col-md-6">
                                    <a class="my-info-box info-box mb-lg-0"
                                        href="{{ url('admin', ['com' => 'user-admin', 'act' => 'man', 'type' => 'tai-khoan']) }}"
                                        title="{{ __('admin.taikhoan2') }}">
                                        <span class="my-info-box-icon info-box-icon bg-danger"><i
                                                class="ti ti-users"></i></span>
                                        <div class="info-box-content text-dark">
                                            <span class="info-box-text text-capitalize">{{ __('admin.taikhoan2') }}</span>
                                            <span class="info-box-number">{{ __('admin.viewmore') }}</span>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-xl-3 col-md-6">
                                    <a class="my-info-box info-box mb-lg-0"
                                        href="{{ url('admin', ['com' => 'user-admin', 'act' => 'man', 'type' => 'tai-khoan']) }}?changepass=1"
                                        title="{{ __('admin.doimatkhau') }}">
                                        <span class="my-info-box-icon info-box-icon bg-success"><i
                                                class="ti ti-key"></i></span>
                                        <div class="info-box-content text-dark">
                                            <span class="info-box-text text-capitalize">{{ __('admin.dimtkhu') }}</span>
                                            <span class="info-box-number">{{ __('admin.viewmore') }}</span>
                                        </div>
                                    </a>
                                </div>
                            @endif
                            <div class="col-xl-3 col-md-6">
                                <a class="my-info-box info-box mb-lg-0"
                                    href="{{ url('admin', ['com' => 'newsletters', 'act' => 'man', 'type' => 'lien-he']) }}"
                                    title="{{ __('admin.thulienhe') }}">
                                    <span class="my-info-box-icon info-box-icon bg-info"><i
                                            class="ti ti-address-book"></i></span>
                                    <div class="info-box-content text-dark">
                                        <span class="info-box-text text-capitalize">{{ __('admin.thulienh') }}</span>
                                        <span class="info-box-number">{{ __('admin.viewmore') }}</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if (!empty($configType->order))
                <div class="mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">{{ __('admin.thngkedonhang') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="row-order text-sm">
                                <div class="item-order">
                                    <div class="my-info-box info-box mb-lg-0">
                                        <div class="info-box-content text-dark">
                                            <span class="info-box-text text-capitalize text-primary bold mb-1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-garden-cart">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M15 17.5a2.5 2.5 0 1 0 5 0a2.5 2.5 0 1 0 -5 0" />
                                                    <path d="M6 8v11a1 1 0 0 0 1.806 .591l3.694 -5.091v.055" />
                                                    <path
                                                        d="M6 8h15l-3.5 7l-7.1 -.747a4 4 0 0 1 -3.296 -2.493l-2.853 -7.13a1 1 0 0 0 -.928 -.63h-1.323" />
                                                </svg> {{ __('admin.midt') }}</span>
                                            <span class="info-box-number">{{ __('admin.soluong') }}:
                                                {{ Func::getOrderSummaryByStatus($order, 1)['count'] }}</span>
                                            <span class="info-box-number">{{ __('admin.tongtien') }}:
                                                {{ Func::getOrderSummaryByStatus($order, 1)['total'] }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="item-order">
                                    <div class="my-info-box info-box mb-lg-0">
                                        <div class="info-box-content text-dark">
                                            <span class="info-box-text text-capitalize text-primary bold mb-1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-cart-copy">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M4 19a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                    <path d="M11.5 17h-5.5v-14h-2" />
                                                    <path d="M6 5l14 1l-1 7h-13" />
                                                    <path d="M15 19l2 2l4 -4" />
                                                </svg> {{ __('admin.daxacnhn') }}</span>
                                            <span class="info-box-number">{{ __('admin.soluong') }}:
                                                {{ Func::getOrderSummaryByStatus($order, 2)['count'] }}</span>
                                            <span class="info-box-number">{{ __('admin.tongtien') }}:
                                                {{ Func::getOrderSummaryByStatus($order, 2)['total'] }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="item-order">
                                    <div class="my-info-box info-box mb-lg-0">
                                        <div class="info-box-content text-dark">
                                            <span class="info-box-text text-capitalize text-primary bold mb-1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-car-garage">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M5 20a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                    <path d="M15 20a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                    <path
                                                        d="M5 20h-2v-6l2 -5h9l4 5h1a2 2 0 0 1 2 2v4h-2m-4 0h-6m-6 -6h15m-6 0v-5" />
                                                    <path d="M3 6l9 -4l9 4" />
                                                </svg> {{ __('admin.danggiaohang') }}</span>
                                            <span class="info-box-number">{{ __('admin.soluong') }}:
                                                {{ Func::getOrderSummaryByStatus($order, 3)['count'] }}</span>
                                            <span class="info-box-number">{{ __('admin.tongtien') }}:
                                                {{ Func::getOrderSummaryByStatus($order, 3)['total'] }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="item-order">
                                    <div class="my-info-box info-box mb-lg-0">
                                        <div class="info-box-content text-dark">
                                            <span class="info-box-text text-capitalize text-primary bold mb-1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-cart-bolt">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M4 19a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                    <path d="M13.5 17h-7.5v-14h-2" />
                                                    <path d="M6 5l14 1l-.858 6.004m-2.642 .996h-10.5" />
                                                    <path d="M19 16l-2 3h4l-2 3" />
                                                </svg> {{ __('admin.dagiao') }}</span>
                                            <span class="info-box-number">{{ __('admin.soluong') }}:
                                                {{ Func::getOrderSummaryByStatus($order, 4)['count'] }}</span>
                                            <span class="info-box-number">{{ __('admin.tongtien') }}:
                                                {{ Func::getOrderSummaryByStatus($order, 4)['total'] }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="item-order">
                                    <div class="my-info-box info-box mb-lg-0">
                                        <div class="info-box-content text-dark">
                                            <span class="info-box-text text-capitalize text-primary bold mb-1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-garden-cart-off">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M15.733 15.732a2.5 2.5 0 1 0 3.544 3.527" />
                                                    <path d="M6 8v11a1 1 0 0 0 1.806 .591l3.694 -5.091v.055" />
                                                    <path
                                                        d="M6 8h2m4 0h9l-3 6.01m-3.319 .693l-4.276 -.45a4 4 0 0 1 -3.296 -2.493l-2.853 -7.13a1 1 0 0 0 -.928 -.63h-1.323" />
                                                    <path d="M3 3l18 18" />
                                                </svg> {{ __('admin.dahuy') }}</span>
                                            <span class="info-box-number">{{ __('admin.soluong') }}:
                                                {{ Func::getOrderSummaryByStatus($order, 5)['count'] }}</span>
                                            <span class="info-box-number">{{ __('admin.tongtien') }}:
                                                {{ Func::getOrderSummaryByStatus($order, 5)['total'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-xl-8 col-md-8 mb-4">
                <div class="card">
                    <div class="card-body">
                        <form class="form-filter-charts row align-items-center mb-1" action="" method="get"
                            name="form-thongke" accept-charset="utf-8">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <select class="form-control select2" name="month" id="month">
                                        <option value="">{{ __('admin.chonthang') }}</option>
                                        @for ($i = 1; $i <= 12; $i++)
                                            @if (isset($_GET['year']))
                                                {{ $selected = $i == $_GET['month'] ? 'selected' : '' }}
                                            @else
                                                {{ $selected = $i == date('m') ? 'selected' : '' }}
                                            @endif

                                            <option value="{{ $i }}" {{ $selected }}>
                                                {{ __('admin.thang') }}
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <select class="form-control select2" name="year" id="year">
                                        <option value="">{{ __('admin.chonnam') }}</option>
                                        @for ($i = 2000; $i <= date('Y') + 20; $i++)
                                            @if (isset($_GET['year']))
                                                {{ $selected = $i == $_GET['year'] ? 'selected' : '' }}
                                            @else
                                                {{ $selected = $i == date('Y') ? 'selected' : '' }}
                                            @endif

                                            <option value="{{ $i }}" {{ $selected }}>
                                                {{ __('admin.nam') }}
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group"><button type="submit"
                                        class="btn btn-success">{{ __('admin.thongke') }}</button></div>
                            </div>
                        </form>
                        <div id="apexMixedChart"></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between">
                        <div class="card-title mb-0">
                            <h5 class="mb-0">{{ __('admin.topiptruycpnhiunht') }}</h5>
                            <small class="text-muted">{{ __('admin.thongkedenngay') }}
                                {{ date('d/m/Y', time()) }}</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="p-0 m-0">
                            @foreach ($topIP ?? [] as $value)
                                <li class="mb-3 last:!mb-0 pb-1 d-flex justify-content-between">
                                    <div class="d-flex align-items-center me-3">
                                        <div class="d-flex line-ip">
                                            <img src="../assets/admin/img/icons/ip.png" alt="ip" />
                                            <h6 class="mb-0"> {{ $value['ip'] }}</h6>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="text-muted text-primary">{{ $value['visits'] }}</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Browser States -->
            <div class="col-xl-6 col-md-6 mb-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between">
                        <div class="card-title m-0 me-2">
                            <h5 class="m-0 me-2">{{ __('admin.trinhduyt') }}</h5>
                            <small class="text-muted">{{ __('admin.thongkedenngay') }}
                                {{ date('d/m/Y', time()) }}</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="p-0 m-0">
                            @foreach ($browser ?? [] as $value)
                                <li class="mb-3 pb-1 d-flex last:!mb-0">
                                    <div class="d-flex w-50 align-items-center me-3">
                                        <img onerror=this.src='@asset('assets/admin/img/icons/brands/browser.png')' ;
                                            src="../assets/admin/img/icons/brands/{{ $value['browser'] }}.png"
                                            alt="{{ $value['browser'] }}" class="me-3" width="35" />
                                        <div>
                                            <h6 class="mb-0">
                                                {{ $value['browser'] }}
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-grow-1 align-items-center">
                                        <div class="progress w-100 me-3" style="height: 8px">
                                            <div class="progress-bar bg-danger" role="progressbar"
                                                style="width: {{ Func::browser($value['browser'], $countBrowser, $value['count'])['numb'] }}%"
                                                aria-valuenow="{{ Func::browser($value['browser'], $countBrowser, $value['count'])['numb'] }}"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <span
                                            class="text-muted text-primary">{{ Func::browser($value['browser'], $countBrowser, $value['count'])['numb'] }}%</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-md-6 mb-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between">
                        <div class="card-title m-0 me-2">
                            <h5 class="m-0 me-2">{{ __('admin.thitbitruycp') }}</h5>
                            <small class="text-muted">{{ __('admin.thongkedenngay') }}
                                {{ date('d/m/Y', time()) }}</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="p-0 m-0">
                            @foreach ($device ?? [] as $value)
                                <li class="mb-3 pb-1 d-flex last:!mb-0">
                                    <div class="d-flex w-50 align-items-center me-3">
                                        <img src="../assets/admin/img/icons/brands/{{ $value['device'] }}.png"
                                            alt="{{ $value['device'] }}" class="me-3" width="35" />
                                        <div>
                                            <h6 class="mb-0"> {{ $value['device'] }}
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-grow-1 align-items-center">
                                        <div class="progress w-100 me-3" style="height: 8px">
                                            <div class="progress-bar bg-danger" role="progressbar"
                                                style="width: {{ Func::device($value['device'], $countDevice, $value['count'])['numb'] }}%"
                                                aria-valuenow="{{ Func::device($value['device'], $countDevice, $value['count'])['numb'] }}"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <span
                                            class="text-muted text-primary">{{ Func::device($value['device'], $countDevice, $value['count'])['numb'] }}%</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <!--/ Sales By Country -->
            @if (env('STATISTIC_KEYWORD_ENABLED', true))
                <div class="mt-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <div class="d-flex justify-content-between">
                                <h5 class="mb-0">Thống kê từ khóa tìm kiếm google</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="DataGoogleSearchConsole"></div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
@push('styles')
    <link rel="stylesheet" href="@asset('assets/admin/vendor/libs/apex-charts/apex-charts.css')" />
@endpush
@push('scripts')
    <script src="@asset('assets/admin/vendor/libs/apex-charts/apexcharts.js')"></script>
    <script>
        if ($('#apexMixedChart').length) {
            var options = {
                colors: [window.templateCustomizer.getColorPrimaryUse()],
                chart: {
                    id: 'apexMixedChart',
                    height: 450,
                    type: 'bar'
                },
                series: [{
                    name: '{{ $LANG['thongketruycap'] }} ' + CHARTS['month'],
                    type: 'line',
                    data: CHARTS['series']
                }],
                stroke: {
                    curve: 'smooth'
                },
                grid: {
                    borderColor: '#e7e7e7',
                    row: {
                        colors: ['#f3f3f3', 'transparent'],
                        opacity: 0.5
                    }
                },
                markers: {
                    size: 1
                },
                dataLabels: {
                    enabled: false
                },
                labels: CHARTS['labels'],
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    floating: true,
                    offsetY: -25,
                    offsetX: -5
                }
            };
            var apexMixedChart = new ApexCharts(document.querySelector('#apexMixedChart'), options);
            apexMixedChart.render();
            window.addEventListener('storageChanged', (e) => {
                const variableColors = window.templateCustomizer.getColorPrimaryUse();
                apexMixedChart.updateOptions({
                    colors: [variableColors]
                });
            });
        }
    </script>
@endpush
