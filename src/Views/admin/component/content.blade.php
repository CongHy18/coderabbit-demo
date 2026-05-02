<div class="card">
    <ul class="nav nav-tabs" id="custom-tabs-three-tab-lang" role="tablist">
        @foreach (config('app.langs') as $k => $v)
            <li class="nav-item">
                <a class="nav-link {{ $k == 'vi' ? 'active' : '' }}" id="tabs-lang" data-bs-toggle="tab"
                    data-bs-target="#tabs-lang-{{ $k }}" role="tab"
                    aria-controls="tabs-lang-{{ $k }}" aria-selected="true">{{ $v }}</a>
            </li>
        @endforeach
    </ul>
    <div class="tab-content" id="custom-tabs-three-tabContent-lang">
        @foreach (config('app.langs') as $k => $v)
            <div class="tab-pane fade show {{ $k == 'vi' ? 'active' : '' }}" id="tabs-lang-{{ $k }}"
                role="tabpanel" aria-labelledby="tabs-lang">
                @if (!empty($name))
                    <div class="form-group last:!mb-0">
                        <label class="form-label" for="name{{ $k }}">{{ __('admin.tieude') }}
                            ({{ $k }}) :</label>
                        <input type="text" class="form-control for-seo text-sm" name="data[name{{ $k }}]"
                            id="name{{ $k }}" placeholder="{{ __('admin.tieude') }} ({{ $k }})"
                            value="{{ !empty(Flash::has('namevi')) ? Flash::get('namevi') : $item['name' . $k] }}"
                            {{ $k == 'vi' ? 'required' : '' }}>
                    </div>
                @endif

                @if (!empty($price))
                    <div class="form-group last:!mb-0">
                        <label class="form-label" for="price">{{ __('admin.gia') }}
                            :</label>
                        <input type="text" class="form-control for-seo text-sm" name="data[price]" id="price"
                            placeholder="{{ __('admin.gia') }}"
                            value="{{ !empty(Flash::has('price')) ? Flash::get('price') : $item['price'] }}"
                            {{ $k == 'vi' ? 'required' : '' }}>
                    </div>
                @endif


                @if (!empty($promotion))
                    <div class="form-group last:!mb-0">
                        <label class="form-label" for="promotion{{ $k }}">{{ __('admin.khuyenmai') }}
                            ({{ $k }}) :</label>
                        <textarea class="form-control for-seo {{ !empty($promotion_cke) ? 'form-control-ckeditor' : '' }} text-sm"
                            name="data[promotion{{ $k }}]" id="promotion{{ $k }}" rows="5"
                            placeholder="{{ __('admin.khuyenmai') }} ({{ $k }})">{{ !empty(Flash::has('promotion' . $k)) ? Flash::get('promotion' . $k) : @$item['promotion' . $k] }}</textarea>
                    </div>
                @endif
                @if (!empty($incentives))
                    <div class="form-group last:!mb-0">
                        <label class="form-label" for="incentives{{ $k }}">{{ __('admin.uudai') }}
                            ({{ $k }}) :</label>
                        <textarea class="form-control for-seo {{ !empty($incentives_cke) ? 'form-control-ckeditor' : '' }} text-sm"
                            name="data[incentives{{ $k }}]" id="incentives{{ $k }}" rows="5"
                            placeholder="{{ __('admin.uudai') }} ({{ $k }})">{{ !empty(Flash::has('incentives' . $k)) ? Flash::get('incentives' . $k) : @$item['incentives' . $k] }}</textarea>
                    </div>
                @endif
                @if (!empty($desc))
                    <div class="form-group last:!mb-0">
                        <label class="form-label" for="desc{{ $k }}">{{ __('admin.mota') }}
                            ({{ $k }}) :</label>
                        <textarea class="form-control for-seo {{ !empty($desc_cke) ? 'form-control-ckeditor' : '' }} text-sm"
                            name="data[desc{{ $k }}]" id="desc{{ $k }}" rows="5"
                            placeholder="{{ __('admin.mota') }} ({{ $k }})">{{ !empty(Flash::has('desc' . $k)) ? Flash::get('desc' . $k) : @$item['desc' . $k] }}</textarea>
                    </div>
                @endif
                @if (!empty($content))
                    <div class="form-group last:!mb-0">
                        <label class="form-label" for="content{{ $k }}">{{ __('admin.noidung') }}
                            ({{ $k }})
                            :</label>
                        @if (env('AI_ENABLED', false))
                            <div id="nina-content-app" class="mb-3 mx-3 d-inline-block"></div>
                        @endif
                        <textarea class="form-control for-seo {{ !empty($content_cke) ? 'form-control-ckeditor' : '' }} text-sm"
                            name="data[content{{ $k }}]" id="content{{ $k }}" rows="5"
                            placeholder="{{ __('admin.noidung') }} ({{ $k }})">{{ !empty(Flash::has('content' . $k)) ? Flash::get('content' . $k) : @$item['content' . $k] }}</textarea>
                    </div>
                @endif
                @if (!empty($parameter))
                    <div class="form-group last:!mb-0">
                        <label class="form-label" for="parameter{{ $k }}">{{ __('admin.thongsokythuat') }}
                            ({{ $k }}):</label>
                        <textarea class="form-control for-seo {{ !empty($parameter_cke) ? 'form-control-ckeditor' : '' }} text-sm"
                            name="data[parameter{{ $k }}]" id="parameter{{ $k }}" rows="5"
                            placeholder="{{ __('admin.thongsokythuat') }} ({{ $k }})">{{ !empty(Flash::has('parameter' . $k)) ? Flash::get('parameter' . $k) : @$item['parameter' . $k] }}</textarea>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@if (!empty($desc_cke) || !empty($content_cke))
    @pushonce('scripts')
        <script src="@asset('assets/admin/ckeditor/ckeditor.js')"></script>
        <script src="@asset('assets/admin/ckeditor/config.js')"></script>
        <script src="@asset('assets/ckfinder/ckfinder.js')"></script>
        <script>
            if ($('.form-control-ckeditor').length) {
                $('.form-control-ckeditor').each(function() {
                    var id = $(this).attr('id');
                    CKEDITOR.replace(id, {
                        on: {
                            paste: function(evt) {
                                var html = (evt.data && evt.data.dataValue) || '';
                                if (/src\s*=\s*["']data:image\//i.test(html)) {
                                    evt.cancel();
                                    alert(LANG.khongchophedananhbase64vuilongtaianhlenbangnutupload);
                                }
                            }
                        }
                    });
                });
            }
        </script>
    @endpushonce
@endif
