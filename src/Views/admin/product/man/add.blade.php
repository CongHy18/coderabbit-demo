@extends('layout')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <div class="app-ecommerce">
            <form class="validation-form" name="form" novalidate method="post" action="{{ url('admin', ['com' => $com, 'act' => 'save', 'type' => $type], ['id' => $item['id'] ?? 0, 'id_list' => $item['id_list'] ?? '', 'id_cat' => $item['id_cat'] ?? '', 'id_item' => $item['id_item'] ?? '', 'id_sub' => $item['id_sub'] ?? '', 'page' => $page]) }}" enctype="multipart/form-data">
                @component('component.buttonAdd')
                @endcomponent
                {!! Flash::getMessages('admin') !!}
                <div class="row">
                    <div class="col-12 col-lg-8">
                        @if (!empty($configMan->slug))
                            @php
                                $slugchange = $act == 'edit' ? 1 : 0;
                            @endphp
                            @component('component.slug', ['slugchange' => $slugchange, 'item' => $item ?? []])
                            @endcomponent
                        @endif
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('admin.thongtin') }} </h3>
                            </div>
                            <div class="card-body card-article">
                                @component('component.content', [
                                    'name' => $configMan->name ?? false,
                                    'desc' => $configMan->desc ?? false,
                                    'desc_cke' => $configMan->desc_cke ?? false,
                                    'content' => $configMan->content ?? false,
                                    'content_cke' => $configMan->content_cke ?? false,
                                    'parameter' => $configMan->parameter ?? false,
                                    'parameter_cke' => $configMan->parameter_cke ?? false,
                                    'promotion' => $configMan->promotion ?? false,
                                    'promotion_cke' => $configMan->promotion_cke ?? false,
                                    'incentives' => $configMan->incentives ?? false,
                                    'incentives_cke' => $configMan->incentives_cke ?? false,
                                    'item' => $item,
                                ])
                                    ;
                                @endcomponent
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-4">
                        @if (!empty($configMan->categories) || !empty($configMan->tags) || !empty($configMan->brand))
                            <div class="card form-group-category mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">{{ __('admin.danhmucsanphm') }}</h5>
                                </div>
                                <div class="card-body">

                                    @if (!empty($configMan->group))
                                        @if (!empty($configMan->categories->list))
                                            <div class="form-group last:!mb-0">
                                                <label class="form-label" for="id_list">{{ __('admin.danhmuccp1') }}</label>
                                                {!! Func::getAjaxCategoryGroup('product_list', 'product_cat', 'list', $type, 'danhmuccap1') !!}
                                            </div>
                                        @endif
                                        @if (!empty($configMan->categories->cat))
                                            <div class="form-group last:!mb-0">
                                                <label class="form-label" for="id_list">{{ __('admin.danhmuccp2') }}</label>
                                                {!! Func::getAjaxCategoryGroup('product_cat', 'product_item', 'cat', $type, __('admin.danhmuc_cap2')) !!}
                                            </div>
                                        @endif
                                        @if (!empty($configMan->categories->item))
                                            <div class="form-group last:!mb-0">
                                                <label class="form-label" for="id_list">{{ __('admin.danhmuccp3') }}</label>
                                                {!! Func::getAjaxCategoryGroup('product_item', 'product_sub', 'item', $type, __('admin.danhmuc_cap3')) !!}
                                            </div>
                                        @endif
                                        @if (!empty($configMan->categories->sub))
                                            <div class="form-group last:!mb-0">
                                                <label class="form-label" for="id_list">{{ __('admin.danhmuccp4') }}</label>
                                                {!! Func::getAjaxCategoryGroup('product_sub', '', 'sub', $type, __('admin.danhmuc_cap4')) !!}
                                            </div>
                                        @endif
                                    @else
                                        @if (!empty($configMan->categories->list))
                                            <div class="form-group last:!mb-0">
                                                <label class="form-label" for="id_list">{{ __('admin.danhmuccp1') }}</label>
                                                {!! Func::getAjaxCategory('product_list', 'product_cat', 'list', $type, __('admin.danhmuccap1')) !!}
                                            </div>
                                        @endif
                                        @if (!empty($configMan->categories->cat))
                                            <div class="form-group last:!mb-0">
                                                <label class="form-label" for="id_list">{{ __('admin.danhmuccp2') }}</label>
                                                {!! Func::getAjaxCategory('product_cat', 'product_item', 'cat', $type, __('admin.danhmuccap2')) !!}
                                            </div>
                                        @endif
                                        @if (!empty($configMan->categories->item))
                                            <div class="form-group last:!mb-0">
                                                <label class="form-label" for="id_list">{{ __('admin.danhmuccp3') }}</label>
                                                {!! Func::getAjaxCategory('product_item', 'product_sub', 'item', $type, __('admin.danhmuccap3')) !!}
                                            </div>
                                        @endif
                                        @if (!empty($configMan->categories->sub))
                                            <div class="form-group last:!mb-0">
                                                <label class="form-label" for="id_list">{{ __('admin.danhmuccp4') }}</label>
                                                {!! Func::getAjaxCategory('product_sub', '', 'sub', $type, __('admin.danhmuccap4')) !!}
                                            </div>
                                        @endif
                                    @endif

                                    @if (!empty($configMan->brand))
                                        <div class="form-group last:!mb-0">
                                            <label class="form-label" for="id_brand">{{ $configMan->brand->title_main_brand }}</label>
                                            {!! Func::getAjaxCategory('product_brand', '', 'brand', $type, __('admin.'.$configMan->brand->title_main_brand)) !!}
                                        </div>
                                    @endif
                                    @if (!empty($configMan->tags))
                                        <div class="form-group last:!mb-0">
                                            <label class="form-label" for="id_tags">{{ __('admin.danhmuctags') }}</label>
                                            {!! Func::getTags(@$item['id'], 'dataTags', 'product_tags', $type) !!}
                                        </div>
                                    @endif

                                </div>
                            </div>
                        @endif

                        @if (!empty($configMan->options2))
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">{{ __('admin.thongtinthem') }}</h5>
                                </div>
                                <div class="card-body">
                                    @foreach ($configMan->options2 as $key => $option)
                                        @if (isset($option->type))
                                            @if ($option->type == 'mp4')
                                                <div class="form-group">
                                                    <div class="upload-video">
                                                        <div class="upload-file mb-3">
                                                            <p>Upload file mp4:</p>
                                                            <label class="upload-file-label w-100 mb-2" for="file-{{ $key }}">
                                                                <div class="custom-file my-custom-file">
                                                                    <input type="file" class="custom-file-input" name="file-{{ $key }}" id="file-{{ $key }}" lang="vi">
                                                                    <label class="custom-file-label mb-0" data-browse="{{ __('admin.chon') }}" for="file-{{ $key }}">{{ __('admin.chonfile') }}</label>
                                                                </div>
                                                            </label>
                                                            <strong class="d-block text-sm">.mp4</strong>
                                                        </div>
                                                        <div class="rounded">
                                                            <div class="box-nhacnen">
                                                                <video width="625" height="320" controls>
                                                                    <source src="{{ assets_photo( '', @$options2[$key], '') }}" type="video/mp4">
                                                                    <source src="movie.ogg" type="video/ogg">
                                                                </video>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @elseif ($option->type == 'file')
                                                <div class="form-group">
                                                    <div class="upload-file">
                                                        <p>{{ __('admin.uploadtptin') }}</p>
                                                        <label class="upload-file-label w-100 mb-2" for="file-{{ $key }}">
                                                            <div class="custom-file my-custom-file">
                                                                <input type="file" class="custom-file-input" name="file-{{ $key }}" id="file-{{ $key }}" lang="vi">
                                                                <label class="custom-file-label mb-0" data-browse="{{ __('admin.chon') }}" for="file-{{ $key }}">{{ __('admin.chonfile') }}</label>
                                                            </div>
                                                        </label>
                                                        @if (@$options2[$key] != '')
                                                            <div class="file-uploaded mb-2">
                                                                <a class="btn btn-sm bg-gradient-primary d-inline-block rounded p-2 align-middle text-white" target="_blank" href="{{ assets_photo( '', @$options2[$key], '') }}" title="{{ __('admin.downloadtptinhintai') }}"><i class="fas fa-download mr-2"></i>{{ __('admin.downloadtptinhintai') }}</a>
                                                            </div>
                                                        @endif
                                                        <strong class="d-block text-sm">{{ config('type.type_file') }}</strong>
                                                    </div>
                                                </div>
                                            @elseif ($option->type == 'code')
                                                <div class="form-group">
                                                    <label for="{{ $key }}">
                                                        <span>{{ $option->title }}:</span>
                                                        <a class="font-weight-normal ml-1 text-sm" href="https://www.google.com/maps" target="_blank" title="{{ __('admin.lymanhung') }}">{{ __('admin.lymanhung') }}</a>
                                                    </label>
                                                    <textarea class="form-control code-javascript text-sm" name="data[options2][{{ $key }}]" id="{{ $key }}" rows="5" placeholder="{{ $option->title }}">{{ !empty(Flash::has($key)) ? Func::decodeHtmlChars(Flash::has($key)) : (!empty($options2[$key]) ? Func::decodeHtmlChars($options2[$key]) : '') }}</textarea>
                                                </div>
                                            @else
                                                <div class="form-group">
                                                    <label for="{{ $key }}">
                                                        <span>{{ $option->title }}:</span>
                                                    </label>
                                                    <input type="{{ $option->type ?? 'text' }}" class="form-control text-sm" name="data[options2][{{ $key }}]" id="{{ $key }}" placeholder="{{ $option->title }}" value="{{ !empty(Flash::has($key)) ? Flash::get($key) : (!empty($options2[$key]) ? $options2[$key] : '') }}">
                                                </div>
                                            @endif
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (!empty($configMan->images))
                            @foreach ($configMan->images as $key => $photo)
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">{{ __('admin.'.$photo->title) }}</h5>
                                    </div>
                                    <div class="card-body">
                                        @php
                                            /* Photo detail */
                                            $photoDetail = [];
                                            $photoAction = 'photo';
                                            $photoDetail['upload'] = 'product';
                                            $photoDetail['image'] = !empty($item) ? $item[$key] : '';
                                            $photoDetail['id'] = !empty($item) ? $item['id'] : 0;
                                            $photoDetail['dimension'] = 'Width: ' . $configMan->images->$key->width . ' px - Height: ' . $configMan->images->$key->height . ' px (' . config('type.type_img') . ')';
                                        @endphp
                                        @component('component.image', ['photoDetail' => $photoDetail, 'photoAction' => 'photo', 'key' => $key])
                                        @endcomponent
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        <div class="card mb-4">
                            @component('component.tinhtrang', ['item' => $item ?? [], 'status' => $configMan->status ?? [], 'stt' => true])
                                @if (!empty($configMan->datePublish))
                                    @component('component.datePublish', ['item' => $item ?? []])
                                    @endcomponent
                                @endif
                            @endcomponent
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('admin.thongtinkhac') }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @if (!empty($configMan->code))
                                    <div class="form-group col-md-3">
                                        <label class="form-label" for="code">{{ __('admin.masanphm') }}</label>
                                        <input type="text" class="form-control" name="data[code]" id="code" placeholder="{{ __('admin.masanpham') }}" value="{{ !empty(Flash::has('code')) ? Flash::get('code') : @$item['code'] }}">
                                    </div>
                                @endif
                                @if (!empty($configMan->regular_price))
                                    <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                                        <label class="form-label" for="regular_price">{{ __('admin.gia') }}</label>
                                        <div class="input-group">
                                            <input type="text" name="data[regular_price]" class="form-control format-price regular_price" placeholder="{{ __('admin.gia2') }}" aria-label="{{ __('admin.gia') }}" id="regular_price" aria-describedby="regular_price" value="{{ !empty(Flash::has('regular_price')) ? Flash::get('regular_price') : @$item['regular_price'] }}" />
                                            <span class="input-group-text" id="regular_price">{{ __('admin.vnd') }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if (!empty($configMan->sale_price))
                                    <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                                        <label class="form-label" for="regular_price">{{ __('admin.giakhuynmai') }}</label>
                                        <div class="input-group">
                                            <input type="text" name="data[sale_price]" class="form-control format-price sale_price" placeholder="{{ __('admin.gia2') }}" aria-label="{{ __('admin.giakhuyenmai') }}" id="sale_price" aria-describedby="sale_price" value="{{ !empty(Flash::has('sale_price')) ? Flash::get('sale_price') : @$item['sale_price'] }}" />
                                            <span class="input-group-text" id="sale_price">{{ __('admin.vnd') }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if (!empty($configMan->sale_price))
                                    <div class="form-group col-md-3 last:!mb-0 md:!mb-0">
                                        <label class="form-label" for="discount">{{ __('admin.chickhu') }}</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control discount text-sm" name="data[discount]" id="discount" aria-label="{{ __('admin.chieckhau') }}" placeholder="{{ __('admin.chieckhau') }}" value="{{ !empty(Flash::has('discount')) ? Flash::get('discount') : @$item['discount'] }}" maxlength="3" readonly>
                                            <span class="input-group-text" id="discount">%</span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>

                @if (!empty($configMan->properties))
                    <div class="col-12 col-lg-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('admin.thuoctinh') }}</h3>
                            </div>
                            <div class="card-body">
                                <div class="list-properties form-group-category">
                                    @if (!empty($propertieslist))
                                        @component('component.propertiesList', ['propertieslist' => $propertieslist, 'item' => $item])
                                        @endcomponent
                                    @endif
                                </div>
                                <div class="group-properties">
                                    @if (!empty($propertiescard))
                                        @foreach ($propertiescard as $key => $value)
                                            @php $code = md5($value['id_properties']) @endphp
                                            @component('component.propertiesCard', ['value' => $value, 'key' => $key, 'code' => $code])
                                            @endcomponent
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (!empty($configMan->gallery))
                    @component('component.filergallery', [
                        'title_main' => __('admin.'.$configMan->title_main),
                        'gallery' => $gallery ?? [],
                        'act' => $act,
                        'folder' => 'product',
                    ])
                    @endcomponent
                @endif

                @if (!empty($configMan->seo))
                    @component('component.seo', ['item' => $item ?? [], 'com' => $com, 'schema' => $configMan->schema])
                    @endcomponent
                @endif

                @if (!empty($configMan->schema))
                    @component('component.schema', ['item' => $item ?? []])
                        <input type="hidden" id="schema-type" value="product">
                    @endcomponent
                @endif

                <input type="hidden" name="id" value="<?= !empty($item['id']) && $item['id'] > 0 ? $item['id'] : '' ?>">
                <input name="csrf_token" type="hidden" value="{{ csrf_token() }}">
                @component('component.buttonAdd')
                @endcomponent

            </form>
        </div>
    </div>
@endsection
