@extends('layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <h4>
            <span>{{ __('admin.quanly') }}</span>/<span class="text-muted fw-light"></span>{{ __('admin.lichs') }}
        </h4>
        <div class="app-ecommerce-category">
            <!-- Category List Table -->
            <div class="card pd-15 bg-main mb-3">
                <div class="row">
                    <div class="col-md-3">
                        @component('component.inputSearch', ['title' => 'Tìm kiếm IP'])
                        @endcomponent
                    </div>
                </div>
            </div>
            <div class="card pd-15 bg-main mb-3">
                <div class="row">
                    <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                        <input type="text" class="form-control" placeholder="DD/MM/YYYY to DD/MM/YYYY" name="date"
                            id="flatpickr-range" />
                    </div>
                    <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                        <a class="btn bg-gradient-success text-white" onclick="actionLog('{{ url('admin',['com'=>$com,'act'=>'man','type'=>$type]) }}')"
                            title="Tìm kiếm"><i class="fas fa-search mr-1"></i>{{ __('admin.timkim') }}</a>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-datatable table-responsive">
                    <table class="datatables-category-list table border-top text-sm">
                        <thead>
                            <tr>
                                <th width="10%" class="text-center">{{ __('admin.thitbi') }}</th>
                                <th width="20%">{{ __('admin.trinhduyt') }}</th>
                                <th width="10%">{{ __('admin.taikhoan') }}</th>
                                <th>{{ __('admin.diachiip') }}</th>
                                <th width="20%">{{ __('admin.ngay') }}</th>
                                <th>{{ __('admin.thaotac') }}</th>
                            </tr>
                        </thead>
                        @if (empty($items))
                            <tbody>
                                <tr>
                                    <td colspan="100" class="text-center">{{ __('admin.khongcodliu') }}</td>
                                </tr>
                            </tbody>
                        @else
                            <tbody>
                                @for ($i = 0; $i < count($items); $i++)
                                    @php 
                                        $data = json_decode($items[$i]->data ?? '', true) ?: [];
                                    @endphp
                                   <tr>
                                        <td class="align-middle">
                                            <div class="text-center">
                                                <img class="mg-auto" src="../assets/admin/img/icons/brands/{{ Func::device($items[$i]['device'], 10)['img'] }}.png"
                                                    alt="{{ $items[$i]['device'] }}" width="35" />
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <a class="text-dark text-break">{{ $items[$i]['user_agent'] }}</a>
                                        </td>
                                         <td class="align-middle">
                                            <a class="text-dark text-break">{{ Func::showName('user',$items[$i]['id_user'],'username') }}</a>
                                        </td>
                                        <td>
                                            <a class="text-dark text-break">{{ $items[$i]['ip'] }}</a>
                                        </td>
                                        <td class="align-middle">
                                            <a class="text-dark text-break">{{ $items[$i]['created_at'] }}</a>
                                        </td>
                                         <td>
                                            <a class="text-dark text-break">
                                                {{ $items[$i]['operation'] }}
                                                <p class="text-primary mt-2">{{ $data['name'.$langadmin] }}</p>
                                            </a>
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        @endif
                    </table>
                </div>
            </div>
            {!! $items->appends(request()->query())->links() !!}
        </div>
    </div>
@endsection
@pushonce('styles')
    <link rel="stylesheet" href="@asset('assets/admin/vendor/libs/flatpickr/flatpickr.css')" />
@endpushonce
@pushonce('scripts')
    <script src="@asset('assets/admin/vendor/libs/flatpickr/flatpickr.js')"></script>
    <script>
        const flatpickrRange = document.querySelector('#flatpickr-range');
        if (typeof flatpickrRange != undefined) {
            flatpickrRange.flatpickr({
                dateFormat: 'd/m/Y',
                mode: 'range',
            });
        }
    </script>
@endpushonce