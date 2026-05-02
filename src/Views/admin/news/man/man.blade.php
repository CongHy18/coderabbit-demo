@extends('layout')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y container-fluid">
    <h4>
        <span>{{ __('admin.quanly') }}</span>/<span class="text-muted fw-light"></span>{{ __('admin.'.$configMan->title_main) }}
    </h4>

    @component('component.buttonMan',['params'=>['id_parent'=>$id_parent]])@endcomponent
    <div class="card pd-15 bg-main mb-3">
        <div class="row">
            <div class="col-md-3 mb-3">
                <h5 class="card-title mb-2">{{ __('admin.ngaytao2') }}</h5>
                <input type="text" class="form-control" placeholder="DD/MM/YYYY to DD/MM/YYYY" name="order_date" id="flatpickr-range" />
            </div>
            <div class="col-md-3">
                @component('component.inputSearch', ['title' => __('admin.'.$configMan->title_main)]) @endcomponent
            </div>
        </div>
    </div>
    @if(!empty($configMan->categories))
    <div class="card pd-15 bg-main mb-3">
        <div class="row">
            @if (!empty($configMan->categories->list))
            <div class="form-group col-md-3 md:!mb-0">
                {!! Func::getLinkCategory('news_list', 'list', $type, __('admin.danhmuccap1')) !!}
            </div>
            @endif
            @if (!empty($configMan->categories->cat))
            <div class="form-group col-md-3 md:!mb-0">
                {!! Func::getLinkCategory('news_cat', 'cat', $type, __('admin.danhmuccap2')) !!}
            </div>
            @endif
            @if (!empty($configMan->categories->item))
            <div class="form-group col-md-3 md:!mb-0">
                {!! Func::getLinkCategory('news_item', 'item', $type, __('admin.danhmuccap3')) !!}
            </div>
            @endif
            @if (!empty($configMan->categories->sub))
            <div class="form-group col-md-3 md:!mb-0">
                {!! Func::getLinkCategory('news_sub', 'sub', $type, __('admin.danhmuccap4')) !!}
            </div>
            @endif
        </div>
    </div>
    @endif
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
                        <th class="text-center w-[70px] !pl-0">{{ __('admin.stt') }}</th>
                        <th width="30%">{{ __('admin.tieud') }}</th>
                        @if (!empty($configMan->show_images))
                        <th>{{ __('admin.hinhanh') }}</th>
                        @endif
                        @if (!empty($configMan->status))
                        @foreach ($configMan->status as $key => $value)
                        <th class="text-lg-center text-center">{{ __('admin.'.$value) }}</th>
                        @endforeach
                        @endif
                        @if (!empty($configMan->oneSignal))
                            <th class="text-lg-center text-center">{{ __('admin.dytin') }}</th>
                        @endif
                        <th class="text-lg-center text-center">{{ __('admin.thaotac') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $k => $v)
                    <tr>
                        <td class="align-middle">
                            <div class="custom-control custom-checkbox my-checkbox">
                                <input {{ !isPermissions(str_replace('-','.',$com).'.'.$type.'.delete')?'disabled':'' }} type="checkbox" class="form-check-input" id="select-checkbox1" value="{{ $v['id'] }}">
                            </div>
                        </td>
                        <td class="align-middle w-[70px] !pl-0">
                            @component('component.inputNumb',['numb'=>$v['numb'],'idtbl'=>$v['id'],'table'=>'news'])@endcomponent
                        </td>
                        <td class="align-middle">
                            @component('component.name',['config'=>$configMan,'name' => $v['name'.$langadmin],'slug'=>$v[$slugadmin],'params'=>['id'=>$v['id'],'id_list'=>$v['id_list'],'id_cat'=>$v['id_cat'],'id_item'=>$v['id_item'],'id_sub'=>$v['id_sub']]])
                            @endcomponent
                            <div class="tool-action mt-2 w-clear">
                                @component('component.buttonAction',['config'=>$configMan,'slug'=>$v[$slugadmin],'params'=>['id'=>$v['id'],'id_list'=>$v['id_list'],'id_cat'=>$v['id_cat'],'id_item'=>$v['id_item'],'id_sub'=>$v['id_sub']]])
                                <div class="dropdown">
                                    <a id="dropdownCopy" data-url="{{ url('copy') }}" data-id="{{ $v['id'] }}" data-table="news" data-com="{{ $com }}" data-type="{{ $type }}" class="nav-link text-success mr-3"><i class="ti ti-copy"></i>Copy</a>
                                </div>
                                @endcomponent
                            </div>
                        </td>
                        @if (!empty($configMan->show_images))
                        <td class="align-middle">
                            <img class="img-preview" onerror=this.src='@asset("assets/images/noimage.png")' ; src="{{assets_photo($configMan->images->photo->thumb,$v['photo'],'thumbs')}}"  alt="{{ $v['name'.$langadmin] }}" title="{{ $v['name'.$langadmin] }}" />
                        </td>
                        @endif
                        @if (!empty($configMan->status))
                        @foreach ($configMan->status as $key => $value)
                        @php $status_array = (!empty($v['status'])) ? explode(',', $v['status']) : array(); @endphp
                        <td class="align-middle text-center">
                            <label class="switch switch-success">
                                @component('component.switchButton',['keyC'=>$key,'idC'=>$v['id'],'tableC'=>'news','status_arrayC'=>$status_array]) @endcomponent
                            </label>
                        </td>
                        @endforeach

                        @if (!empty($configMan->oneSignal))
                            <td class="text-lg-center text-center "><a href="{{ url('admin', ['com' => $com, 'act' => 'send', 'type' => $type], ['id' => $v['id']]) }}" class="btn btn-primary  text-white"><i class="ti ti-bell-ringing"></i></a></td>
                        @endif

                        @endif
                        <td class="align-middle text-center">
                            @component('component.buttonList',['params'=>['id'=>$v['id'],'id_list'=>$v['id_list'],'id_cat'=>$v['id_cat'],'id_item'=>$v['id_item'],'id_sub'=>$v['id_sub'],'id_parent'=>$id_parent]])@endcomponent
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

    @component('component.buttonMan',['params'=>['id_parent'=>$id_parent]])
    @endcomponent

</div>
@endsection

@pushonce("styles")
    <link rel="stylesheet" href="@asset("assets/admin/vendor/libs/flatpickr/flatpickr.css")" />
@endpushonce
@pushonce("scripts")
    <script src="@asset("assets/admin/vendor/libs/flatpickr/flatpickr.js")"></script>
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