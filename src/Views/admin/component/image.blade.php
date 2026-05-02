<div class="photoUpload-zone">
    <div class="crop-view-popup d-block">
        <div class="setting-crop">
            <input type="hidden" name="additionalData" id="additionalData" value="someAdditionalData">
            <ul class="hide-crop mb-3">
                <li>
                    <button id="cropButton-{{ @$key ?: 'photo' }}" type="button"
                        class="cropButton btn-primary btn-crop-img"><i class="ti ti-crop"></i> {{ __('admin.ctanh') }}</button>
                </li>
            </ul>
            <div class="actions mb-3 mt-2" id="actions-{{ @$key ?: 'photo' }}">
                <div class="docs-buttons">
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary" data-method="rotate" data-option="-45"
                            title="Rotate Left">
                            <span class="docs-tooltip" data-toggle="tooltip" title="cropper.rotate(-45)">
                                <i class="ti ti-rotate-2"></i>
                            </span>
                        </button>
                        <button type="button" class="btn btn-primary" data-method="rotate" data-option="45"
                            title="Rotate Right">
                            <span class="docs-tooltip" data-toggle="tooltip" title="cropper.rotate(45)">
                                <i class="ti ti-rotate-clockwise-2"></i>
                            </span>
                        </button>
                    </div>

                    <div class="btn-group">
                        <button type="button" class="btn btn-primary" data-method="zoom" data-option="0.1"
                            title="Zoom In">
                            <span class="docs-tooltip" data-toggle="tooltip" title="cropper.zoom(0.1)">
                                <i class="ti ti-zoom-in"></i>
                            </span>
                        </button>
                        <button type="button" class="btn btn-primary" data-method="zoom" data-option="-0.1"
                            title="Zoom Out">
                            <span class="docs-tooltip" data-toggle="tooltip" title="cropper.zoom(-0.1)">
                                <i class="ti ti-zoom-out"></i>
                            </span>
                        </button>
                    </div>

                    <div class="docs-data px-2">
                        <div class="input-group my-2">
                            <input type="number" class="form-control cropWidth" id="cropWidth-{{ @$key ?: 'photo' }}"
                                placeholder="width">
                            <span class="input-group-append">
                                <span class="input-group-text">px</span>
                            </span>
                        </div>
                        <div class="input-group my-2">
                            <input type="number" class="form-control cropHeight" id="cropHeight-{{ @$key ?: 'photo' }}"
                                placeholder="height">
                            <span class="input-group-append">
                                <span class="input-group-text">px</span>
                            </span>
                        </div>
                    </div>

                    <div class="btn-group w-100 px-2">
                        <button type="button" class="btn btn-primary crop-reset" id="crop-reset-{{ @$key ?: 'photo' }}"
                            data-method="reset" title="Reset">
                            <span class="docs-tooltip" data-toggle="tooltip" title="cropper.reset()">
                                <i class="ti ti-refresh"></i> {{ __('admin.lamlai') }}
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <ul>
                <li>
                    <button id="saveButton-{{ @$key ?: 'photo' }}" type="button"
                        class="saveButton btn-primary btn-crop-img"><i class="ti ti-circle-plus"></i> {{ __('admin.pdung') }}</button>
                </li>
            </ul>
            <div class="view-size">{{ $photoDetail['dimension'] }}</div>
        </div>
        <div class="view-cropper">
            <div class="photoUpload-detail" id="photoUpload-preview-{{ @$key ?: 'photo' }}">
                @if (!empty($photoDetail['image']))
                    <a class="img-container">
                        <img class="rounded" onerror="this.src='../assets/images/noimage.png';"
                            data-src="{{ upload($photoDetail['image']) }}" src="{{ upload($photoDetail['image']) }}"
                            alt="Alt photo" title="Alt photo" />
                    </a>
                @else
                    <img class="rounded" onerror="this.src='../assets/images/noimage.png';"
                        src="{{ upload($photoDetail['image']) }}" alt="Alt photo" title="Alt photo" />
                @endif
                <div class="justify-content-center mt-3 flex flex-wrap items-center gap-10">
                    <button type="button" class="crop-popup btn-primary btn-crop-img"
                        id="crop-popup-{{ @$key ?: 'photo' }}">{{ __('admin.chinhsaanh') }}</button>
                    @if (!empty($photoDetail['image']) && !empty($photoDetail['id']))
                        <div class="delete-photo" id="delete-photo-{{ @$key ?: 'photo' }}"
                            data-id="{{ $photoDetail['id'] }}" data-key="{{ @$key ?: 'photo' }}"
                            data-table="{{$com=='photo-album' ? 'photo' : $com }}" data-upload={{ $photoDetail['upload'] }}>{{ __('admin.xoaanh') }}</div>
                    @endif
                </div>
                <div class="text-center mt-3">
                    <button type="button" class="btn btn-sm btn-outline-primary js-choose-from-upload"
                        data-key="{{ @$key ?: 'photo' }}" data-type="Upload" data-start="Upload:/">
                        {{ __('admin.chonhinhtupload') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="file-photo">
        <label class="photoUpload-file" id="photo-zone-{{ @$key ?: 'photo' }}"
            for="file-zone-{{ @$key ?: 'photo' }}">
            <input type="file" class="file-zone-{{ @$key ?: 'photo' }}" name="file-{{ @$key ?: 'photo' }}"
                id="file-zone-{{ @$key ?: 'photo' }}">
            <input type="hidden" class="cropFile" name="cropFile-{{ @$key ?: 'photo' }}"
                id="cropFile-{{ @$key ?: 'photo' }}">
            <i class="ti ti-cloud-upload"></i>
            <p class="photoUpload-drop">{{ __('admin.keovathahinhvaoday') }}</p>
            <p class="photoUpload-or">{{ __('admin.hoc') }}</p>
            <p class="photoUpload-choose btn btn-sm js-open-ckfinder">{{ __('admin.chonhinh') }}</p>
        </label>
        <div class="photoUpload-dimension mt-2">{{ $photoDetail['dimension'] }}</div>
        @if ($type == 'favicon')
            <div class="photoUpload-dimension text-primary">{{ __('admin.kichthuockhuyenkhich') }} 48x48px, 96x96px, 144x144px
                (ico,png)</div>
        @endif
    </div>

</div>
