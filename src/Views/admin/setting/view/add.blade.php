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
                            <div class="form-group">
                                <label class="form-label" for="keyword">Keyword:</label>
                                <input type="text" required class="form-control text-sm" name="data[keyword]" id="name" placeholder="Keyword" value="{{ !empty(Flash::has('keyword')) ? Flash::get('keyword') : $item['keyword'] }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="link">Link seo:</label>
                                <input type="text" required class="form-control text-sm" name="data[link]" id="name" placeholder="Link seo" value="{{ !empty(Flash::has('link')) ? Flash::get('link') : $item['link'] }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="backlink">Back link:</label>
                                <input type="text" required class="form-control  text-sm" name="data[backlink]" id="backlink" placeholder="Back link" value="{{ !empty(Flash::has('backlink')) ? Flash::get('backlink') : $item['backlink'] }}">
                            </div>
                            <div class="form-group mb-0">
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