@extends('layout')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y container-fluid">
    <div class="app-ecommerce">
        <form class="validation-form" novalidate method="post" action="{{ url('admin',['com'=>$com,'act'=>'save','type'=>$type],['id'=>$item['id']??0,'page'=>$page]) }}" enctype="multipart/form-data">
            @component('component.buttonAdd') @endcomponent
            {!! Flash::getMessages('admin') !!}
            <div class="row">
                <div class="col-12 col-lg-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('admin.thongtinlinkdiuhung') }}</h3>
                        </div>
                        <div class="card-body card-article">
                            <div class="card">
                                <ul class="nav nav-tabs" id="custom-tabs-three-tab-lang" role="tablist">
                                    @foreach (config("app.langs") as $k => $v)
                                        <li class="nav-item">
                                            <a class="nav-link {{ $k == "vi" ? "active" : "" }}" id="tabs-lang" data-bs-toggle="tab" data-bs-target="#tabs-lang-{{ $k }}" role="tab" aria-controls="tabs-lang-{{ $k }}" aria-selected="true">{{ $v }}</a>
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="tab-content" id="custom-tabs-three-tabContent-lang">
                                    @foreach (config("app.langs") as $k => $v)
                                        <div class="tab-pane fade show {{ $k == "vi" ? "active" : "" }}" id="tabs-lang-{{ $k }}" role="tabpanel" aria-labelledby="tabs-lang">
                                        
                                            <div class="form-group last:!mb-0">
                                                <label class="form-label" for="name{{ $k }}">{{ __('admin.tieude') }} ({{ $k }}) :</label>
                                                <input type="text" class="form-control text-sm" name="data[name{{ $k }}]" id="name{{ $k }}" placeholder="{{ __('admin.tieude') }} ({{ $k }})" value="{{ !empty(Flash::has("name".$k)) ? Flash::get("name".$k) : $item["name" . $k] }}" {{ $k == "vi" ? "required" : "" }}>
                                            </div>

                                            <div class="form-group last:!mb-0">
                                                <label class="form-label" for="redirect{{ $k }}">{{ __('admin.link') }} ({{ $k }}) :</label>
                                                <input type="text" class="form-control  text-sm" name="data[redirect{{ $k }}]" id="redirect{{ $k }}" placeholder="{{ __('admin.link') }} ({{ $k }})" value="{{ !empty(Flash::has("redirect".$k)) ? Flash::get("redirect".$k) : $item["redirect" . $k] }}" {{ $k == "vi" ? "required" : "" }}>
                                            </div>
        
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="form-group mt-3 last:!mb-0">
                                @php $status_array = !empty($item['status']) ? explode(',', $item['status']) : []; @endphp
                                @if (!empty($configMan->status))
                                @foreach ($configMan->status as $key => $value)
                                <div class="form-group d-inline-block mb-2 me-5">
                                    <label for="{{ $key }}-checkbox" class="d-inline-block align-middle mb-0 mr-2">{{ __('admin.'.$value) }}:</label>
                                    <label class="switch switch-success">
                                        <input type="checkbox" name="status[{{ $key }}]" class="switch-input custom-control-input show-checkbox" id="{{ $key }}-checkbox" {{ (empty($status_array) && empty($item['id']) ? 'checked' : in_array($key, $status_array)) ? 'checked' : '' }}>
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on">
                                                <i class="ti ti-check"></i>
                                            </span>
                                            <span class="switch-off">
                                                <i class="ti ti-x"></i>
                                            </span>
                                        </span>
                                    </label>
                                </div>
                                @endforeach
                                @endif
                            </div>
                            <div class="form-group mt-3 mb-0">
                                <label for="numb" class="d-inline-block form-label align-middle mb-0 mr-2">{{ __('admin.stht2') }}</label>
                                <input type="number" class="form-control form-control-mini w-25 text-left d-inline-block align-middle text-sm" min="0" name="data[numb]" id="numb" placeholder="{{ __('admin.sothutu') }}" value="{{ !empty($item['numb']) ? $item['numb'] : 1 }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" name="id" value="<?= !empty($item['id']) && $item['id'] > 0 ? $item['id'] : '' ?>">
            <input name="csrf_token" type="hidden" value="{{ csrf_token() }}">
            @component('component.buttonAdd') @endcomponent
        </form>
    </div>
</div>
@endsection