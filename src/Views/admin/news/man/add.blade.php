@extends("layout")

@section("content")
    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <div class="app-ecommerce">
            <form class="validation-form" novalidate method="post" action="{{ url("admin", ["com" => $com, "act" => "save", "type" => $type], ["id" => $item["id"] ?? 0, "id_list" => $item["id_list"] ?? "", "id_cat" => $item["id_cat"] ?? "", "id_item" => $item["id_item"] ?? "", "id_sub" => $item["id_sub"] ?? "", "page" => $page]) }}" enctype="multipart/form-data">
                @component("component.buttonAdd", ["params" => ["id_parent" => $id_parent]])
                @endcomponent

                {!! Flash::getMessages("admin") !!}
                <div class="row">
                    <div class="col-12 col-lg-8">
                        @if (!empty($configMan->slug))
                            @php
                                $slugchange = $act == "edit" ? 1 : 0;
                                $item = !empty($item) ? $item : [];
                            @endphp
                            @component("component.slug", ["slugchange" => $slugchange, "item" => $item])
                            @endcomponent
                        @endif
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('admin.thongtin') }}
                                </h3>
                            </div>
                            <div class="card-body card-article">
                                @component("component.content", [
                                    "name" => $configMan->name ?? false,
                                    "desc" => $configMan->desc ?? false,
                                    "desc_cke" => $configMan->desc_cke ?? false,
                                    "content" => $configMan->content ?? false,
                                    "content_cke" => $configMan->content_cke ?? false,
                                    "item" => $item,
                                ])
                                @endcomponent

                                @if (!empty($configMan->link))
                                    <div class="form-group mt-3">
                                        <label class="form-label" for="link">Link:</label>
                                        <input type="text" class="form-control for-seo text-sm" name="data[link]" id="link" placeholder="Link" value="{{ !empty(Flash::has("link")) ? Flash::get("link") : $item["link"] }}">
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        @if (!empty($configMan->categories) || !empty($configMan->tags))
                            <div class="card form-group-category mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">{{ __('admin.danhmuc') }}</h5>
                                </div>
                                <div class="card-body">
                                    @if (!empty($configMan->categories->list))
                                        <div class="form-group">
                                            <label class="form-label" for="id_list">{{ __('admin.danhmuccp1') }}</label>
                                            {!! Func::getAjaxCategory("news_list", "news_cat", "list", $type, "danhmuccap1") !!}
                                        </div>
                                    @endif
                                    @if (!empty($configMan->categories->cat))
                                        <div class="form-group">
                                            <label class="form-label" for="id_list">{{ __('admin.danhmuccp2') }}</label>
                                            {!! Func::getAjaxCategory("news_cat", "news_item", "cat", $type, __('admin.danhmuc_cap2')) !!}
                                        </div>
                                    @endif
                                    @if (!empty($configMan->categories->item))
                                        <div class="form-group">
                                            <label class="form-label" for="id_list">{{ __('admin.danhmuccp3') }}</label>
                                            {!! Func::getAjaxCategory("news_item", "news_sub", "item", $type, __('admin.danhmuc_cap3')) !!}
                                        </div>
                                    @endif
                                    @if (!empty($configMan->categories->sub))
                                        <div class="form-group">
                                            <label class="form-label" for="id_list">{{ __('admin.danhmuccp4') }}</label>
                                            {!! Func::getAjaxCategory("news_sub", "", "sub", $type, __('admin.danhmuc_cap4')) !!}
                                        </div>
                                    @endif
                                    @if (!empty($configMan->tags))
                                        <div class="form-group last:!mb-0">
                                            <label class="form-label" for="id_tags">{{ __('admin.danhmuctags') }}</label>
                                            {!! Func::getTags(@$item["id"], "dataTags", "news_tags", $type) !!}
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
                                            @if ($option->type == "mp4")
                                                <div class="form-group">
                                                    <div class="upload-video">
                                                        <div class="upload-file mb-3">
                                                            <p>{{ __('admin.uploadfilemp4') }}</p>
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
                                                                    <source src="{{ assets_photo("file", "", @$options2[$key], "") }}" type="video/mp4">
                                                                    <source src="movie.ogg" type="video/ogg">
                                                                </video>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @elseif ($option->type == "file")
                                                <div class="form-group">
                                                    <div class="upload-file">
                                                        <p>{{ __('admin.uploadtptin') }}</p>
                                                        <label class="upload-file-label w-100 mb-2" for="file-{{ $key }}">
                                                            <div class="custom-file my-custom-file">
                                                                <input type="file" class="custom-file-input" name="file-{{ $key }}" id="file-{{ $key }}" lang="vi">
                                                                <label class="custom-file-label mb-0" data-browse="{{ __('admin.chon') }}" for="file-{{ $key }}">{{ __('admin.chonfile') }}</label>
                                                            </div>
                                                        </label>
                                                        @if (@$options2[$key] != "")
                                                            <div class="file-uploaded mb-2">
                                                                <a class="btn btn-sm bg-gradient-primary d-inline-block rounded p-2 align-middle text-white" target="_blank" href="{{ assets_photo("file", "", @$options2[$key], "") }}" title="{{ __('admin.downloadtptinhintai') }}"><i class="fas fa-download mr-2"></i>{{ __('admin.downloadtptinhintai') }}</a>
                                                            </div>
                                                        @endif
                                                        <strong class="d-block text-sm">{{ config("type.type_file") }}</strong>
                                                    </div>
                                                </div>
                                            @elseif ($option->type == "code")
                                                <div class="form-group">
                                                    <label for="{{ $key }}">
                                                        <span>{{ $option->title }}:</span>
                                                        <a class="font-weight-normal ml-1 text-sm" href="https://www.google.com/maps" target="_blank" title="{{ __('admin.lymanhung') }}">{{ __('admin.lymanhung') }}</a>
                                                    </label>
                                                    <textarea class="form-control code-javascript text-sm" name="data[options2][{{ $key }}]" id="{{ $key }}" rows="5" placeholder="{{ $option->title }}">{{ !empty(Flash::has($key)) ? Func::decodeHtmlChars(Flash::has($key)) : (!empty($options2[$key]) ? Func::decodeHtmlChars($options2[$key]) : "") }}</textarea>
                                                </div>
                                            @else
                                                <div class="form-group">
                                                    <label for="{{ $key }}">
                                                        <span>{{ $option->title }}:</span>
                                                    </label>
                                                    <input type="{{ $option->type ?? "text" }}" class="form-control text-sm" name="data[options2][{{ $key }}]" id="{{ $key }}" placeholder="{{ $option->title }}" value="{{ !empty(Flash::has($key)) ? Flash::get($key) : (!empty($options2[$key]) ? $options2[$key] : "") }}">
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
                                            $photoAction = "photo";
                                            $photoDetail["upload"] = "news";
                                            $photoDetail["image"] = !empty($item) ? $item[$key] : "";
                                            $photoDetail["id"] = !empty($item) ? $item["id"] : 0;
                                            $photoDetail["dimension"] = "Width: " . $configMan->images->$key->width . " px - Height: " . $configMan->images->$key->height . " px (" . config("type.type_img") . ")";
                                        @endphp
                                        @component("component.image", ["photoDetail" => $photoDetail, "photoAction" => "photo", "key" => $key])
                                        @endcomponent
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        @if (!empty($configMan->file))
                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label class="change-file mb-1 mr-2" for="file-taptin">
                                            <p>{{ __('admin.uploadtptin') }}</p>
                                            <strong class="ml-2">
                                                <span class="btn btn-sm btn-primary">{{ __('admin.chontptin') }}</span>
                                                <div><b class="text-split text-sm"></b></div>
                                            </strong>
                                        </label>
                                        <strong class="d-block mb-2 mt-2 text-sm">{{ config("type.type_file") }}</strong>
                                        <div class="custom-file my-custom-file d-none">
                                            <input type="file" class="custom-file-input" name="file-taptin" id="file-taptin">
                                            <label class="custom-file-label" for="file-taptin">{{ __('admin.chonfile') }}</label>
                                        </div>
                                        
                                        @if (isset($item['file']) && $item['file'] != '') 
                                        <a class="btn btn-sm bg-gradient-primary d-inline-block mb-1 rounded p-2 align-middle text-white" href="{{ assets_photo("file", "", $item["file"], "") }}" target="_blank" title="{{ __('admin.downloadtptinhintai') }}">{{ __('admin.downloadtptinhintai') }}</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="card mb-4">
                            @component("component.tinhtrang", ["item" => $item ?? [], "status" => $configMan->status ?? [], "stt" => true])
                                @if (!empty($configMan->datePublish))
                                    @component("component.datePublish", ["item" => $item ?? []])
                                    @endcomponent
                                @endif
                            @endcomponent
                        </div>
                    </div>
                </div>
                @if (!empty($configMan->gallery))
                    @component("component.filergallery", [
                        "title_main" => __('admin.'.$configMan->title_main),
                        "gallery" => $gallery ?? [],
                        "act" => $act,
                        "folder" => "news",
                    ])
                    @endcomponent
                @endif
                @if (!empty($configMan->seo))
                    @component("component.seo", ["item" => $item ?? [], "com" => $com, "schema" => $configMan->schema])
                    @endcomponent
                @endif
                @if (!empty($configMan->schema))
                    @component("component.schema", ["item" => $item ?? []])
                        <input type="hidden" id="schema-type" value="news">
                    @endcomponent
                @endif
                <input type="hidden" name="id" value="<?= !empty($item["id"]) && $item["id"]> 0 ? $item["id"] : "" ?>">
                <input type="hidden" name="id_parent" value="<?= !empty($id_parent) && $id_parent > 0 ? $id_parent : "" ?>">
                <input name="csrf_token" type="hidden" value="{{ csrf_token() }}">
                @component("component.buttonAdd", ["params" => ["id_parent" => $id_parent]])
                @endcomponent
            </form>
        </div>
    </div>
@endsection
