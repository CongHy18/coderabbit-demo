@extends('layout')

@section('content')

    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <h4>
            <span>{{ __('admin.quanly') }}</span>/<span class="text-muted fw-light"></span>{{ __('admin.'.$configMan->title_main) }}
        </h4>
        @component('component.buttonMan',['params'=>[]])@endcomponent
        <div class="card pd-15 bg-main mb-3 navbar-detached">
            <div class="card pd-15 bg-main mb-3">
                <div class="col-md-3">
                    @component('component.inputSearch', ['title' => __('admin.timkiem')])
                    @endcomponent
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-datatable table-responsive">
                    <table class="datatables-category-list table border-top text-sm">
                        <thead>
                            <tr>
                                <th class="align-middle w-[60px]">
                                    <div class="custom-control custom-checkbox my-checkbox">
                                        <input {{ !isPermissions(str_replace('-','.',$com).'.'.$type.'.delete')?'disabled':'' }} type="checkbox" class="form-check-input" id="selectall-checkbox">
                                    </div>
                                </th>
                                <th width="30%">{{ __('admin.tieud') }}</th>
                                <th>{{ __('admin.ngaytao') }}</th>
                                <th>{{ __('admin.ngayxoa') }}</th>
                                <th>{{ __('admin.loai') }}</th>
                                <th class="text-lg-center text-center">{{ __('admin.thaotac') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $k => $v)
                                <tr>
                                    <td class="align-middle">
                                        <div class="custom-control custom-checkbox my-checkbox">
                                            <input {{ !isPermissions(str_replace('-','.',$com).'.'.$type.'.delete')?'disabled':'' }} type="checkbox" class="form-check-input" id="select-checkbox1" data-model = "{{ get_class($v) }}" value="{{ $v['id'] }}">
                                        </div>
                                    </td>
                      
                                    <td class="align-middle content-link">
                                        <a class="text-dark text-break text-center">{!! $v['namevi']??'Đơn hàng - '.$v['code'] !!}</a>
                                    </td>
                                     <td class="align-middle">
                                        <a class="text-dark text-break">{{ $v['created_at'] }}</a>
                                    </td>
                                    <td class="align-middle">
                                        <a class="text-dark text-break">{{ $v['deleted_at'] }}</a>
                                    </td>
                                     <td class="align-middle">
                                        <a class="text-dark text-break">{{ $v['type']??'don-hang' }}</a>
                                    </td>
                                    <td class="align-middle text-center">
                                        @component('component.buttonList',['params'=>['id'=>$v['id'],'model'=>get_class($v)]])
                                           <a class="text-primary mr-2" href="{{ url('admin', ['com' => $com, 'act' => 'restore', 'type' => $type],['id'=>$v['id'],'model' => get_class($v)]) }}"><i
                                            class="ti ti-arrow-back-up-double" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="{{ __('admin.khoiphuc') }}"></i></a> 
                                        @endcomponent
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100" class="text-center">{{ __('admin.khongcodliu') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {!! $items->appends(request()->query())->links() !!}
        </div>
        @component('component.buttonMan',['params'=>[]])@endcomponent
    </div>
@endsection
