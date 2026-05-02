@extends('layout')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y container-fluid">
    <h4 class="py-3 mb-2"> {{ __('admin.quanlydiuhunglink') }} </h4>
    @component('component.buttonMan')
    <a id="cayview" class="btn btn-success text-white" title="{{ __('admin.themdanhsachcayview') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="icon icon-tabler icons-tabler-outline icon-tabler-chart-histogram">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M3 3v18h18" />
            <path d="M20 18v3" />
            <path d="M16 16v5" />
            <path d="M12 13v8" />
            <path d="M8 16v5" />
            <path d="M3 11c6 0 5 -5 9 -5s3 5 9 5" />
        </svg>
        <span class="ml-2">{{ __('admin.cayview') }}</span>
    </a>
    <div id="pickaxe">
        <a id="stopcay" class="btn btn-outline-secondary rounded ms-2"><i
                class="ti ti-player-pause mr-2"></i>Stop</a>
        <img class="img-view ms-2" src="../assets/admin/img/view/pick-axe.gif" alt="axe" style="height:38px;">
    </div>
    @endcomponent
    <div class="app-ecommerce-category mb-3">
        <div class="card">
            <div class="card-datatable table-responsive">
                <table class="datatables-category-list table border-top text-sm">
                    <thead>
                        <tr>
                            <th class="align-middle w-[60px]">
                                <div class="custom-control custom-checkbox my-checkbox">
                                    <input {{ !isPermissions(str_replace('-', '.', $com) . '.' . $type . '.delete') ? 'disabled' : '' }}
                                        type="checkbox" class="form-check-input" id="selectall-checkbox">
                                </div>
                            </th>
                            <th class="text-center w-[70px] !pl-0">STT</th>
                            <th width="15%">{{ __('admin.tkhoa') }}</th>
                            <th width="30%">Link</th>
                            <th width="30%">Back Link</th>
                            <th class="text-lg-center text-center">{{ __('admin.thaotac') }}</th>
                        </tr>
                    </thead>

                    <body>
                        @forelse($items as $k => $v)
                            <tr>
                                <td class="align-middle">
                                    <div class="custom-control custom-checkbox my-checkbox">
                                        <input {{ !isPermissions(str_replace('-', '.', $com) . '.' . $type . '.delete') ? 'disabled' : '' }}
                                            value="{{ $v['id'] }}" type="checkbox" class="form-check-input" id="">
                                    </div>
                                </td>
                                <td class="align-middle w-[70px] !pl-0">
                                    @component('component.inputNumb', ['numb' => $v['numb'], 'idtbl' => $v['id'], 'table' => 'photo'])@endcomponent
                                </td>
                                <td class="align-middle">
                                    <a class="text-dark text-break">{{ $v['keyword'] }}</a>
                                </td>
                                <td class="align-middle">
                                    <a class="text-dark text-break">{{ $v['link'] }}</a>
                                </td>
                                <td class="align-middle">
                                    <a class="text-dark text-break">{{ $v['backlink'] }}</a>
                                </td>
                                <td class="align-middle text-center">
                                    <a class="text-primary mr-2"
                                        href="{{url('admin', ['com' => $com, 'act' => 'edit', 'type' => $type])}}?id={{ $v['id'] }}"
                                        title="{{ __('admin.chinhsua') }}"><i class="ti ti-edit"></i></a>
                                    <a class="text-danger" id="delete-item"
                                        data-url="{{url('admin', ['com' => $com, 'act' => 'delete', 'type' => $type])}}?id={{ $v['id'] }}"
                                        title="{{ __('admin.xoa') }}"><i class="ti ti-trash"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="100" class="text-center">{{ __('admin.khongcodliu') }}</td>
                            </tr>
                        @endforelse
                    </body>
                </table>
            </div>
        </div>
        {!! $items->appends(request()->query())->links() !!}

    </div>
    @component('component.buttonMan')@endcomponent
</div>
@endsection
