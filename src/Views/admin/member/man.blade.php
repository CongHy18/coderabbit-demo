@extends('layout')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <h4>
            <span>{{ __('admin.quanlykhachhang') }}</span>
        </h4>
        @component('component.buttonMan', ['linkAddC' => url('member.add')])
        @endcomponent
        <div class="card mb-3">
            <div class="card-datatable table-responsive">
                <table class="datatables-category-list border-top table text-sm">
                    <thead>
                        <tr>
                            <th class="w-[60px] align-middle">
                                <div class="custom-control custom-checkbox my-checkbox">
                                    <input type="checkbox" class="form-check-input" id="selectall-checkbox">
                                </div>
                            </th>
                            <th class="w-[70px] !pl-0 text-center">STT</th>
                            <th>{{ __('admin.sdinthoai2') }}</th>
                            <th>{{ __('admin.thongtin') }}</th>
                            <th>Email</th>
                            <th class="text-lg-center text-center">{{ __('admin.kichhoat') }}</th>
                            <th class="text-lg-center text-center">{{ __('admin.thaotac') }}</th>
                        </tr>
                    </thead>
                    @if (empty($count))
                        <tbody>
                            <tr>
                                <td colspan="100" class="text-center">{{ __('admin.khongcodliuthanhvien') }}</td>
                            </tr>
                        </tbody>
                    @else
                        <tbody>
                            @foreach ($items ?? [] as $k => $v)
                                <tr>
                                    <td class="align-middle">
                                        <div class="custom-control custom-checkbox my-checkbox">
                                            <input type="checkbox" class="form-check-input" id="select-checkbox1" value="{{ $v['id'] }}">
                                        </div>
                                    </td>
                                    <td class="w-[70px] !pl-0 align-middle">
                                        @component('component.inputNumb', ['numb' => $v['numb'], 'idtbl' => $v['id'], 'table' => 'member'])
                                        @endcomponent
                                    </td>
                                    <td class="align-middle">
                                        <a href="{{ url('member.edit', null, ['id' => $v['id']]) }}" class="text-dark text-break"><b>{{ $v['phone'] }}</b></a>
                                    </td>
                                    <td class="align-middle">
                                        <b class="text-dark text-break">{{ $v['fullname'] }}</b> <br>
                                        <small href="javascript:void(0)" class="text-dark text-break">{{ $v['email'] }}</small>
                                    </td>
                                    <td class="align-middle">
                                        <a href="javascript:void(0)" class="text-dark text-break">{{ $v['email'] }}</a>
                                    </td>
                                    @php $status_array = (!empty($v['status'])) ? explode(',', $v['status']) : []; @endphp
                                    <td class="text-center align-middle">
                                        <label class="switch switch-primary">
                                            <input type="checkbox" class="switch-input custom-control-input show-checkbox" id="show-checkbox-hienthi-{{ $v['id'] }}" data-table="member" data-id="{{ $v['id'] }}" data-attr="hienthi" data-url="{{ url('status') }}" {{ in_array('hienthi', $status_array) ? 'checked' : '' }}>
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on"> <i class="ti ti-check"></i> </span>
                                                <span class="switch-off"> <i class="ti ti-x"></i> </span>
                                            </span>
                                        </label>
                                    </td>

                                    <td class="text-center align-middle">
                                        @component('component.buttonList', [
                                            'params' => [
                                                'id' => $v['id'],
                                            ],
                                        ])
                                            <a class="text-primary mr-2" href="{{ url('member.edit', null, ['action' => 'changepass', 'id' => $v['id']]) }}"><i class="ti ti-lock-open" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" title="{{ __('admin.capnhatmatkhau') }}"></i></a>
                                        @endcomponent
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    @endif
                </table>
            </div>
        </div>

        {!! $items->appends(request()->query())->links() !!}

        @component('component.buttonMan', ['linkAddC' => url('member.add')])
        @endcomponent

    </div>
@endsection
