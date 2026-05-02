@extends('layout')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <h4>
            <span>{{ __('admin.quanly') }}</span>/<span
                class="text-muted fw-light"></span>{{ __('admin.' . $configMan->title_main) }}
        </h4>
        @component('component.buttonMan')
        @endcomponent
        @if (Func::chekcPermission($tb . '.import.' . $type . '.man', $permissions))
            @if (!empty($configMan->excel->import))
                @component('component.excelImport', [
                    'url' => 'product-import/man/' . $type,
                    'title' => $configMan->excel->import->title_main_excel,
                ])
                @endcomponent
            @endif
        @endif
        <div class="card pd-15 bg-main mb-3">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <h5 class="card-title mb-2">{{ __('admin.ngaytao2') }}</h5>
                    <input type="text" class="form-control" placeholder="DD/MM/YYYY to DD/MM/YYYY" name="order_date"
                        id="flatpickr-range" />
                </div>
                <div class="col-md-3">
                    @component('component.inputSearch', ['title' => __('admin.' . $configMan->title_main)])
                    @endcomponent
                </div>
            </div>
        </div>
        @if (!empty($configMan->categories))
            <div class="card pd-15 bg-main mb-3">
                <div class="row">
                    @if (!empty($configMan->categories->list))
                        <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                            {!! Func::getLinkCategory('product_list', 'list', $type, __('admin.danhmuccap1'), $langadmin) !!}
                        </div>
                    @endif
                    @if (!empty($configMan->categories->cat))
                        <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                            {!! Func::getLinkCategory('product_cat', 'cat', $type, __('admin.danhmuccap2'), $langadmin) !!}
                        </div>
                    @endif
                    @if (!empty($configMan->categories->item))
                        <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                            {!! Func::getLinkCategory('product_item', 'item', $type, __('admin.danhmuccap3'), $langadmin) !!}
                        </div>
                    @endif
                    @if (!empty($configMan->categories->sub))
                        <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                            {!! Func::getLinkCategory('product_sub', 'sub', $type, __('admin.danhmuccap4'), $langadmin) !!}
                        </div>
                    @endif
                </div>
            </div>
        @endif
        <div class="card">

            <div class="card-datatable table-responsive">

                <table class="datatables-category-list table border-top text-sm">
                    <thead>
                        <tr>
                            <th class="align-middle w-[60px]">
                                <div class="custom-control custom-checkbox my-checkbox">
                                    <input
                                        {{ !isPermissions(str_replace('-', '.', $com) . '.' . $type . '.delete') ? 'disabled' : '' }}
                                        type="checkbox" class="form-check-input" id="selectall-checkbox">
                                </div>
                            </th>
                            <th class="text-center w-[70px] !pl-0">{{ __('admin.stt') }}</th>
                            <th width="20%">{{ __('admin.tieud') }}</th>
                            @if (!empty($configMan->show_images))
                                <th>{{ __('admin.hinhanh') }}</th>
                            @endif
                            @if (!empty($configMan->gallery))
                                <th>{{ __('admin.thuvien') }}</th>
                            @endif
                            @if (!empty($configMan->posts))
                                <th>{{ __('admin.baivit') }}</th>
                            @endif
                            @foreach ($configMan->status ?? [] as $key => $value)
                                <th class="text-lg-center text-center">{{ __('admin.' . $value) }}</th>
                            @endforeach
                            <th class="text-lg-center text-center">{{ __('admin.thaotac') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $k => $v)
                            <tr>
                                <td class="align-middle">
                                    <div class="custom-control custom-checkbox my-checkbox">
                                        <input
                                            {{ !isPermissions(str_replace('-', '.', $com) . '.' . $type . '.delete') ? 'disabled' : '' }}
                                            type="checkbox" class="form-check-input" id="select-checkbox1"
                                            value="{{ $v['id'] }}">
                                    </div>
                                </td>
                                <td class="align-middle w-[70px] !pl-0">
                                    @component('component.inputNumb', ['numb' => $v['numb'], 'idtbl' => $v['id'], 'table' => 'product'])
                                    @endcomponent
                                </td>
                                <td class="align-middle">
                                    @component('component.name', [
                                        'slug' => $v[$slugadmin],
                                        'name' => $v['name' . $langadmin],
                                        'params' => [
                                            'id' => $v['id'],
                                            'id_list' => $v['id_list'],
                                            'id_cat' => $v['id_cat'],
                                            'id_item' => $v['id_item'],
                                            'id_sub' => $v['id_sub'],
                                            'id_brand' => $v['id_brand'],
                                        ],
                                    ])
                                    @endcomponent
                                    <div class="tool-action mt-2 w-clear">
                                        @component('component.buttonAction', [
                                            'slug' => $v[$slugadmin],
                                            'params' => [
                                                'id' => $v['id'],
                                                'id_list' => $v['id_list'],
                                                'id_cat' => $v['id_cat'],
                                                'id_item' => $v['id_item'],
                                                'id_sub' => $v['id_sub'],
                                                'id_brand' => $v['id_brand'],
                                            ],
                                        ])
                                            @if (!empty($configMan->quick_edit))
                                                @if (Func::chekcPermission($tb . $kind . '.' . $type . '.edit', $permissions))
                                                    <div class="dropdown">
                                                        <a data-bs-toggle="collapse" href="#product-{{ $v['id'] }}"
                                                            role="button" aria-expanded="false" aria-controls="collapseExample"
                                                            class="nav-link text-secondary mr-2"><i
                                                                class="ti ti-device-ipad-check mr-1"></i>Quick edit</a>
                                                    </div>
                                                @endif
                                            @endif

                                            <div class="dropdown">
                                                <a id="dropdownCopy" data-url="{{ url('copy') }}"
                                                    data-id="{{ $v['id'] }}" data-table="product"
                                                    data-com="{{ $com }}" data-type="{{ $type }}"
                                                    class="nav-link text-success mr-2"><i class="ti ti-copy"></i>Copy</a>
                                            </div>
                                        @endcomponent
                                    </div>
                                </td>
                                @if (!empty($configMan->show_images))
                                    <td class="align-middle">
                                        <img class="img-preview"
                                            src="{{ assets_photo($configMan->images->photo->thumb, $v['photo'], 'thumbs') }}"
                                            alt="{{ $v['name' . $langadmin] }}" title="{{ $v['name' . $langadmin] }}" />
                                    </td>
                                @endif
                                @if (!empty($configMan->gallery))
                                    <td class="align-middle">
                                        <div class="dropdown btn-dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                                {{ __('admin.themanh') }}
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                                @foreach ($configMan->gallery as $key => $vgallery)
                                                    <li><a class="dropdown-item"
                                                            href="{{ url('admin', ['com' => 'product-album', 'act' => 'man', 'type' => $type], ['gallery' => $key, 'id_parent' => $v['id']]) }}">{{ __('admin.' . $vgallery->title_main_photo) }}</a>
                                                    </li>
                                                @endforeach
                                                @if (!empty($configMan->properties) && !empty(Func::checkPhotoProperties($v['list_properties'])))
                                                    <li><a class="dropdown-item"
                                                            href="{{ url('admin', ['com' => 'product-photo', 'act' => 'man', 'type' => $type], ['id_product' => $v['id']]) }}">{{ __('admin.hinhanhthuoctinh') }}</a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </td>
                                @endif
                                @if (!empty($configMan->posts))
                                    <td class="align-middle">
                                        <div class="dropdown btn-dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                                {{ __('admin.thembaivit') }}
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                                @foreach ($configMan->posts as $key => $vposts)
                                                    <li><a class="dropdown-item"
                                                            href="{{ url('admin', ['com' => 'news', 'act' => 'man', 'type' => $key], ['id_parent' => $v['id']]) }}">{{ $vposts }}</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </td>
                                @endif
                                @foreach ($configMan->status ?? [] as $key => $value)
                                    @php $status_array = (!empty($v['status'])) ? explode(',', $v['status']) : array(); @endphp
                                    <td class="align-middle text-center">
                                        <label class="switch switch-success">
                                            @component('component.switchButton', [
                                                'keyC' => $key,
                                                'idC' => $v['id'],
                                                'tableC' => 'product',
                                                'status_arrayC' => $status_array,
                                            ])
                                            @endcomponent
                                        </label>
                                    </td>
                                @endforeach
                                <td class="align-middle text-center">
                                    @component('component.buttonList', [
                                        'params' => [
                                            'id' => $v['id'],
                                            'id_list' => $v['id_list'],
                                            'id_cat' => $v['id_cat'],
                                            'id_item' => $v['id_item'],
                                            'id_sub' => $v['id_sub'],
                                            'id_brand' => $v['id_brand'],
                                        ],
                                    ])
                                    @endcomponent
                                </td>

                            </tr>
                            <tr class="quick-view" data-id="{{ $v['id'] }}">
                                <td class="p-0 border-bottom-0" colspan="100">
                                    <div class="collapse border-bottom-1" id="product-{{ $v['id'] }}">
                                        <div class="card-body">
                                            <div class="row">
                                                @if (!empty($configMan->code))
                                                    <div class="form-group col-md-3">
                                                        <label class="form-label">{{ __('admin.masanphm') }}</label>
                                                        <input type="text" class="form-control"
                                                            placeholder="{{ __('admin.masanpham') }}" data-type="code"
                                                            data-table="{{ $tb }}"
                                                            value="{{ @$v['code'] }}">
                                                    </div>
                                                @endif
                                                @if (!empty($configMan->regular_price))
                                                    <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                                                        <label class="form-label">{{ __('admin.gia') }}</label>
                                                        <div class="input-group">
                                                            <input type="text"
                                                                class="form-control format-price regular_price"
                                                                placeholder="{{ __('admin.gia2') }}"
                                                                aria-label="{{ __('admin.gia') }}"
                                                                aria-describedby="regular_price" data-type="regular_price"
                                                                data-table="{{ $tb }}"
                                                                value="{{ @$v['regular_price'] }}" />
                                                            <span class="input-group-text">{{ __('admin.vnd') }}</span>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if (!empty($configMan->sale_price))
                                                    <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                                                        <label class="form-label">{{ __('admin.giakhuynmai') }}</label>
                                                        <div class="input-group">
                                                            <input type="text"
                                                                class="form-control format-price sale_price"
                                                                placeholder="{{ __('admin.gia2') }}"
                                                                aria-label="{{ __('admin.giakhuyenmai') }}"
                                                                aria-describedby="sale_price" data-type="sale_price"
                                                                data-table="{{ $tb }}"
                                                                value="{{ @$v['sale_price'] }}" />
                                                            <span class="input-group-text">{{ __('admin.vnd') }}</span>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if (!empty($configMan->sale_price))
                                                    <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                                                        <label class="form-label">{{ __('admin.chickhu') }}</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control discount text-sm"
                                                                aria-label="{{ __('admin.chieckhau') }}"
                                                                placeholder="{{ __('admin.chieckhau') }}"
                                                                value="{{ @$v['discount'] }}" maxlength="3" readonly>
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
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
        @component('component.buttonMan')
        @endcomponent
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
