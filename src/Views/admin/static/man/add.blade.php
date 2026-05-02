@extends('layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <div class="app-ecommerce">
            <form class="validation-form" novalidate method="post" action="{{ url('admin', ['com' => $com, 'act' => 'save', 'type' => $type], ['id' => $item['id'] ?? 0]) }}" enctype="multipart/form-data">
                @component('component.buttonAdd')
                @endcomponent
                {!! Flash::getMessages('admin') !!}
                <div class="row">
                    <div class="col-12 col-lg-8">
                        @if (!empty($configMan->slug))
                            @php
                                $slugchange = $act == 'edit' ? 1 : 0;
                                $item = !empty($item) ? $item : [];
                            @endphp
                            @component('component.slug', ['slugchange' => $slugchange, 'item' => $item])
                            @endcomponent
                        @endif
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('admin.thongtin') }}
                                </h3>
                            </div>
                            <div class="card-body card-article">
                                @component('component.content', [
                                    'name' => $configMan->name ?? false,
                                    'desc' => $configMan->desc ?? false,
                                    'desc_cke' => $configMan->desc_cke ?? false,
                                    'content' => $configMan->content ?? false,
                                    'content_cke' => $configMan->content_cke ?? false,
                                    'item' => $item,
                                ])
                                @endcomponent
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-4">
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
                                            $photoDetail['upload'] = 'news';
                                            $photoDetail['image'] = !empty($item) ? $item[$key] : '';
                                            $photoDetail['id'] = !empty($item) ? $item['id'] : '';
                                            $photoDetail['dimension'] = 'Width: ' . $configMan->images->$key->width . ' px - Height: ' . $configMan->images->$key->height . ' px (' . config('type.type_img') . ')';
                                        @endphp
                                        @component('component.image', ['photoDetail' => $photoDetail, 'photoAction' => 'photo', 'key' => $key])
                                        @endcomponent
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        @if (@$configMan->status)
                            <div class="card mb-4">
                                @component('component.tinhtrang', ['item' => $item ?? [], 'status' => $configMan->status ?? []])
                                @endcomponent
                            </div>
                        @endif
                    </div>
                </div>
                @if (!empty($configMan->gallery))
                    @component('component.filergallery', [
                        'title_main' => $configMan->title_main,
                        'gallery' => $gallery ?? [],
                        'act' => $act,
                        'folder' => 'news',
                    ])
                    @endcomponent
                @endif
                @if (!empty($configMan->seo))
                    @component('component.seo', ['item' => $item ?? [], 'com' => $com])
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

@push('styles')
    <link rel="stylesheet" href="@asset('assets/admin/codemirror/lib/codemirror.css')" />
    <link rel="stylesheet" href="@asset('assets/admin/codemirror/addon/hint/show-hint.css')" />
    <link rel="stylesheet" href="@asset('assets/admin/codemirror/addon/dialog/dialog.css')" />
    <link rel="stylesheet" href="@asset('assets/admin/codemirror/addon/display/fullscreen.css')" />
    <link rel="stylesheet" href="@asset('assets/admin/codemirror/addon/search/matchesonscrollbar.css')" />
    <link rel="stylesheet" href="@asset('assets/admin/codemirror/theme/duotone-light.css')" />
    <link rel="stylesheet" href="@asset('assets/admin/codemirror/theme/bespin.css')" />
@endpush
@push('scripts')
    <script src="@asset('assets/admin/codemirror/lib/codemirror.js')" type="text/javascript"></script>
    <script src="@asset('assets/admin/codemirror/mode/javascript/javascript.js')" type="text/javascript"></script>
    <script src="@asset('assets/admin/codemirror/mode/clike/clike.js')" type="text/javascript"></script>
    <script src="@asset('assets/admin/codemirror/addon/hint/show-hint.js')" type="text/javascript"></script>
    <script src="@asset('assets/admin/codemirror/addon/hint/javascript-hint.js')" type="text/javascript"></script>
    <script src="@asset('assets/admin/codemirror/addon/scroll/annotatescrollbar.js')" type="text/javascript"></script>
    <script src="@asset('assets/admin/codemirror/addon/search/matchesonscrollbar.js')" type="text/javascript"></script>
    <script src="@asset('assets/admin/codemirror/addon/edit/closebrackets.js')" type="text/javascript"></script>
    <script src="@asset('assets/admin/codemirror/addon/edit/matchbrackets.js')" type="text/javascript"></script>
    <script type="text/javascript">
        var editor = {};
        let codejavascript = document.getElementsByClassName('code-javascript');
        let codephp = document.getElementsByClassName('code-php');
        for (var index = 0; index < codejavascript.length; index++) {
            code(codejavascript[index], 'javascript');
        }
        for (var index = 0; index < codephp.length; index++) {
            code(codephp[index], 'php');
        }

        function code($element, $lang = 'javascript') {
            let isDarkStyle = window.Helpers.isDarkStyle();
            editor[$element.name] = CodeMirror.fromTextArea($element, {
                mode: $lang,
                theme: !isDarkStyle ? 'duotone-light' : 'bespin',
                tabSize: 2,
                lineNumbers: true,
                lineWrapping: true,
                styleActiveLine: true,
                styleSelectedText: true,
                matchBrackets: true,
                autoCloseBrackets: true
            });
        }
        document.addEventListener('alpine:init', () => {
            Alpine.store('UrlAdmin', {
                urladmin: '<?= !empty(Flash::has('admin_url')) ? Flash::get('admin_url') : @$options['admin_url'] ?? 'admin' ?>',
                get isValidLength() {
                    return this.urladmin.length >= 4;
                },
                get checkForLetter() {
                    return /[a-zA-Z]/.test(this.urladmin);
                },
                sanitizeInput() {
                    this.urladmin = this.urladmin
                        .normalize('NFD')
                        .replace(/[\u0300-\u036f]/g, '')
                        .replace(/[^a-zA-Z0-9]/g, '')
                        .replace(/\s+/g, '')
                        .toLowerCase();
                },
            });
        });
    </script>
@endpush
