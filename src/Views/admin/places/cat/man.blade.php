@extends("layout")

@section("content")

    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <h4>
            <span>{{ __('admin.quanly') }}</span>/<span class="text-muted fw-light"></span>{{ $configMan->categories->cat->title_main_categories }}
        </h4>

        @component("component.buttonMan")
        @endcomponent

        <div class="card pd-15 bg-main mb-3">
            <div class="col-md-3">
                @component("component.inputSearch", ["title" => __('admin.timkiem')])
                @endcomponent
            </div>
        </div>

        <div class="card pd-15 bg-main mb-3">
            <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                {!! Func::getLinkCategory("city", "city", $type, __('admin.tinhthanhpho')) !!}
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-datatable table-responsive">
                <table class="datatables-category-list border-top table text-sm">
                    <thead>
                        <tr>
                            <th class="w-[60px] align-middle">
                                <div class="custom-control custom-checkbox my-checkbox">
                                    <input {{ !isPermissions(str_replace("-", ".", $com) . "." . $type . ".delete") ? "disabled" : "" }} type="checkbox" class="form-check-input" id="selectall-checkbox">
                                </div>
                            </th>
                            <th class="w-[70px] !pl-0 text-center">STT</th>
                            <th>{{ __('admin.tieud') }}</th>
                            @if (!empty($configMan->categories->cat->status_categories))
                                @foreach ($configMan->categories->cat->status_categories as $key => $value)
                                    <th class="text-lg-center text-center">{{ $value }}</th>
                                @endforeach
                            @endif
                            <th class="text-lg-center text-center">{{ __('admin.thaotac') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $k => $v)
                            <tr>
                                <td class="align-middle">
                                    <div class="custom-control custom-checkbox my-checkbox">
                                        <input {{ !isPermissions(str_replace("-", ".", $com) . "." . $type . ".delete") ? "disabled" : "" }} type="checkbox" class="form-check-input" id="select-checkbox1" value="{{ $v["id"] }}">
                                    </div>
                                </td>
                                <td class="w-[70px] !pl-0 align-middle">
                                    @component("component.inputNumb", ["numb" => $v["numb"], "idtbl" => $v["id"], "table" => "district"])
                                    @endcomponent
                                </td>
                                <td class="align-middle">
                                    <a class="text-dark text-break">{{ $v["name"] }}</a>
                                    <div class="tool-action w-clear mt-2">
                                        @component("component.buttonAction", [
                                            "config" => $configMan->categories->cat,
                                            "slug" => $v["slugvi"],
                                            "params" => ["id" => $v["id"], "id_city" => $v["id_city"]],
                                        ])
                                            @if (!empty($configMan->categories->cat->copy_categories))
                                                <div class="dropdown">
                                                    <a id="dropdownCopy" data-url="{{ url("copy") }}" data-id="{{ $v["id"] }}" data-table="district" data-com="{{ $com }}" data-type="{{ $type }}" class="nav-link text-success mr-3"><i class="ti ti-copy"></i>Copy</a>
                                                </div>
                                            @endif
                                        @endcomponent
                                    </div>
                                </td>

                                @if (!empty($configMan->categories->cat->status_categories))
                                    @foreach ($configMan->categories->cat->status_categories as $key => $value)
                                        @php $status_array = (!empty($v['status'])) ? explode(',', $v['status']) : array(); @endphp
                                        <td class="text-center align-middle">
                                            <label class="switch switch-success">
                                                @component("component.switchButton", [
                                                    "keyC" => $key,
                                                    "idC" => $v["id"],
                                                    "tableC" => "district",
                                                    "status_arrayC" => $status_array,
                                                ])
                                                @endcomponent
                                            </label>
                                        </td>
                                    @endforeach
                                @endif
                                
                                <td class="text-center align-middle">
                                    @component("component.buttonList", ["params" => ["id" => $v["id"], "id_city" => $v["id_city"]]])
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

        @component("component.buttonMan")
        @endcomponent

    </div>
@endsection
