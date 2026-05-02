@extends('layout')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <h4 class="py-3 mb-2"> <span>{{ __('admin.quanly') }}</span>/<span class="text-muted fw-light"></span>{{ __('admin.'.$configMan->title_main) }} </h4>
        @component('component.buttonMan')@endcomponent
        <div class="card pd-15 bg-main mb-3">
            <div class="col-md-3">
                @component('component.inputSearch', ['title' => __('admin.timkiem')]) @endcomponent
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
                            <th class="text-center w-[70px] !pl-0">{{ __('admin.stt') }}</th>
                            <th width="30%">{{ __('admin.tieud') }}</th>
                            @if (!empty($configMan->show_images))
                                <th>{{ __('admin.hinhanh') }}</th>
                            @endif
                            @if (!empty($configMan->link))
                            <th>{{ __('admin.link') }}</th>
                            @endif
                            @if (!empty($configMan->link_video))
                            <th>{{ __('admin.linkvideo') }}</th>
                            @endif
                            @foreach ($configMan->status??[] as $key => $value)
                                <th class="text-lg-center text-center">{{ __('admin.'.$value) }}</th>
                            @endforeach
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
                                @component('component.inputNumb',['numb'=>$v['numb'],'idtbl'=>$v['id'],'table'=>'photo'])@endcomponent
                            </td>
                            <td class="align-middle">
                                @component('component.name',['name'=>$v['name'.$langadmin],'slug'=>$v['slugvi'],'params'=>['id'=>$v['id']]])@endcomponent
                            </td>
                            @if (!empty($configMan->show_images))
                            <td class="align-middle">
                                <img class="img-preview" onerror=this.src='@asset("assets/images/noimage.png")'; src="{{assets_photo($configMan->thumb,$v['photo'],'thumbs')}}" alt="{{ $v['name'.$langadmin] }}" title="{{ $v['name'.$langadmin] }}" />
                            </td>
                            @endif
                            @if (!empty($configMan->link))
                            <td><a class="text-dark text-break">{{ $v['link'] }}</a></td>
                            @endif
                            @if (!empty($configMan->link_video))
                            <td><a class="text-dark text-break">{{ $v['link_video'] }}</a></td>
                            @endif
                            @foreach ($configMan->status??[] as $key => $value)
                                @php $status_array = (!empty($v['status'])) ? explode(',', $v['status']) : array(); @endphp
                                <td class="align-middle text-center">
                                    <label class="switch switch-success">
                                        @component('component.switchButton',['keyC'=>$key,'idC'=>$v['id'],'tableC'=>'photo','status_arrayC'=>$status_array]) @endcomponent
                                    </label>
                                </td>
                            @endforeach
                            <td class="align-middle text-center">
                                @component('component.buttonList',['params'=>['id'=>$v['id']]])@endcomponent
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
        @component('component.buttonMan')@endcomponent
    </div>
@endsection
